<?php

namespace App\Services\Notifications;

use App\Models\NotificationLog;
use App\Models\NotificationTemplate;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Single entry point for every outbound email and WhatsApp message.
 *
 * THE SAFETY MODEL
 * ----------------
 * Nothing is actually delivered unless BOTH are true:
 *   1. APP_ENV === 'production'
 *   2. The super admin has flipped "Delivery mode" to Live
 *
 * Otherwise the message is rendered in full, written to the notification log
 * with status "simulated", and surfaced in the admin UI behind a banner. This
 * means you can develop the entire notification suite — and let a client review
 * the copy — with zero risk of a half-finished template reaching a real
 * customer's inbox or phone. Every log row records the environment it ran in,
 * so there is an audit trail of exactly what would have been sent.
 */
class NotificationService
{
    public function __construct(
        protected WhatsAppService $whatsapp,
    ) {}

    /** Are we actually allowed to deliver? */
    public function isLive(): bool
    {
        return app()->environment('production') && Setting::bool('notifications_live', false);
    }

    /** Human-readable reason we are not sending, or null when live. */
    public function simulationReason(): ?string
    {
        if (! app()->environment('production')) {
            return 'APP_ENV is "'.app()->environment().'" — messages are simulated until the app runs in production.';
        }

        if (! Setting::bool('notifications_live', false)) {
            return 'Delivery mode is set to Simulate in Settings → Notification delivery.';
        }

        return null;
    }

    /**
     * Send a template to a recipient on every enabled channel.
     *
     * @param  array{email?:string|null, phone?:string|null, name?:string|null}  $to
     * @param  array<string,mixed>  $data  placeholder values
     * @return array{email: ?NotificationLog, whatsapp: ?NotificationLog}
     */
    public function send(string $templateKey, array $to, array $data = [], ?Model $notifiable = null): array
    {
        $template = NotificationTemplate::where('key', $templateKey)->first();

        if (! $template) {
            Log::warning('Notification template missing', ['key' => $templateKey]);

            return ['email' => null, 'whatsapp' => null];
        }

        $data = array_merge($this->globalData(), $data);

        return [
            'email'    => $this->sendEmail($template, $to, $data, $notifiable),
            'whatsapp' => $this->sendWhatsApp($template, $to, $data, $notifiable),
        ];
    }

    // -----------------------------------------------------------------
    // Email
    // -----------------------------------------------------------------

    public function sendEmail(NotificationTemplate $template, array $to, array $data, ?Model $notifiable = null): ?NotificationLog
    {
        $email = $to['email'] ?? null;

        if (! $email || ! $template->email_enabled || ! config('notifications.email_enabled', true)) {
            return null;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->log($template->key, 'email', $email, $to['name'] ?? null, null, null,
                'failed', 'Invalid email address', $notifiable);
        }

        $subject = $this->render($template->subject ?? '', $data);
        $body    = $this->render($template->body_html ?? '', $data);
        $html    = $this->wrapLayout($subject, $body, $data);

        if (! $this->isLive()) {
            return $this->log($template->key, 'email', $email, $to['name'] ?? null, $subject, $html,
                'simulated', $this->simulationReason(), $notifiable);
        }

        try {
            Mail::html($html, function ($m) use ($email, $to, $subject) {
                $m->to($email, $to['name'] ?? null)->subject($subject);

                if (config('notifications.bcc_admin') && $bcc = config('notifications.support_email')) {
                    $m->bcc($bcc);
                }
            });

            return $this->log($template->key, 'email', $email, $to['name'] ?? null, $subject, $html,
                'sent', null, $notifiable, 'smtp');
        } catch (\Throwable $e) {
            Log::error('Email send failed', ['to' => $email, 'error' => $e->getMessage()]);

            return $this->log($template->key, 'email', $email, $to['name'] ?? null, $subject, $html,
                'failed', $e->getMessage(), $notifiable, 'smtp');
        }
    }

    // -----------------------------------------------------------------
    // WhatsApp
    // -----------------------------------------------------------------

    public function sendWhatsApp(NotificationTemplate $template, array $to, array $data, ?Model $notifiable = null): ?NotificationLog
    {
        $phone = $to['phone'] ?? null;

        if (! $phone || ! $template->whatsapp_enabled || ! config('notifications.whatsapp_enabled', true)) {
            return null;
        }

        $normalized = $this->whatsapp->normalizeNumber($phone);

        if (! $normalized) {
            return $this->log($template->key, 'whatsapp', $phone, $to['name'] ?? null, null, null,
                'failed', 'Invalid phone number — must be a valid E.164 mobile number', $notifiable);
        }

        $body = $this->render($template->whatsapp_body ?? '', $data);

        if (trim($body) === '') {
            return null;
        }

        if (! $this->isLive()) {
            return $this->log($template->key, 'whatsapp', $normalized, $to['name'] ?? null, null, $body,
                'simulated', $this->simulationReason(), $notifiable);
        }

        try {
            $ref = $this->whatsapp->send($normalized, $body, $template->whatsapp_template_name, $data);

            return $this->log($template->key, 'whatsapp', $normalized, $to['name'] ?? null, null, $body,
                'sent', null, $notifiable, config('services.whatsapp.provider'), $ref);
        } catch (\Throwable $e) {
            Log::error('WhatsApp send failed', ['to' => $normalized, 'error' => $e->getMessage()]);

            return $this->log($template->key, 'whatsapp', $normalized, $to['name'] ?? null, null, $body,
                'failed', $e->getMessage(), $notifiable, config('services.whatsapp.provider'));
        }
    }

    // -----------------------------------------------------------------

    /** Replace {{ placeholders }} with values; unknown ones are stripped. */
    public function render(string $content, array $data): string
    {
        return preg_replace_callback('/\{\{\s*([a-z0-9_\.]+)\s*\}\}/i', function ($m) use ($data) {
            return (string) ($data[$m[1]] ?? '');
        }, $content) ?? '';
    }

    protected function globalData(): array
    {
        return [
            'app_name'      => Setting::get('site_name', config('app.name')),
            'support_email' => Setting::get('support_email', ''),
            'support_phone' => Setting::get('support_phone', ''),
            'app_url'       => config('app.url'),
            'year'          => date('Y'),
            'date'          => now()->format('d M Y'),
        ];
    }

    /** Minimal, mobile-safe HTML shell. Inline styles only — email clients demand it. */
    protected function wrapLayout(string $subject, string $body, array $data): string
    {
        $app = e($data['app_name'] ?? config('app.name'));
        $support = e($data['support_email'] ?? '');
        $year = date('Y');

        return <<<HTML
<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{$subject}</title></head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f5f9;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;">
<tr><td style="padding:24px 28px 8px;">
<div style="font-size:18px;font-weight:700;color:#0f172a;">{$app}</div>
</td></tr>
<tr><td style="padding:8px 28px 28px;color:#334155;font-size:15px;line-height:1.65;">
{$body}
</td></tr>
<tr><td style="padding:18px 28px;background:#f8fafc;border-top:1px solid #e2e8f0;color:#94a3b8;font-size:12px;line-height:1.6;">
Need help? Reply to this email or write to {$support}.<br>
&copy; {$year} {$app}
</td></tr>
</table>
</td></tr></table>
</body></html>
HTML;
    }

    protected function log(
        ?string $key, string $channel, string $recipient, ?string $name,
        ?string $subject, ?string $body, string $status, ?string $error = null,
        ?Model $notifiable = null, ?string $provider = null, ?string $ref = null
    ): NotificationLog {
        return NotificationLog::create([
            'template_key'     => $key,
            'channel'          => $channel,
            'recipient'        => $recipient,
            'recipient_name'   => $name,
            'subject'          => $subject,
            'body'             => $body,
            'status'           => $status,
            'error'            => $error,
            'environment'      => app()->environment(),
            'provider'         => $provider,
            'provider_ref'     => $ref,
            'notifiable_type'  => $notifiable ? $notifiable::class : null,
            'notifiable_id'    => $notifiable?->getKey(),
            'sent_at'          => $status === 'sent' ? now() : null,
        ]);
    }
}
