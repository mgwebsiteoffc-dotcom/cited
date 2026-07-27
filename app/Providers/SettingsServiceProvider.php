<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

/**
 * Overlays database settings onto Laravel's runtime config.
 *
 * The .env file remains the bootstrap fallback; anything the super admin sets
 * in the panel wins. This is what lets a non-developer rotate an SMTP password
 * or swap an AI key without SSH access or a redeploy.
 */
class SettingsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Never explode during `migrate` on a fresh database or in CI.
        if ($this->app->runningUnitTests() || ! $this->tableReady()) {
            return;
        }

        try {
            $this->apply();
        } catch (\Throwable $e) {
            report($e);
        }
    }

    protected function tableReady(): bool
    {
        try {
            return Schema::hasTable('settings') && Schema::hasColumn('settings', 'is_encrypted');
        } catch (\Throwable) {
            return false;
        }
    }

    protected function apply(): void
    {
        $s = fn (string $k, $d = null) => Setting::get($k, $d);

        // ---------------- Mail ----------------
        if ($mailer = $s('mail_mailer')) {
            config([
                'mail.default'                        => $mailer,
                'mail.mailers.smtp.host'              => $s('mail_host', config('mail.mailers.smtp.host')),
                'mail.mailers.smtp.port'              => (int) $s('mail_port', config('mail.mailers.smtp.port')),
                'mail.mailers.smtp.username'          => $s('mail_username', config('mail.mailers.smtp.username')),
                'mail.mailers.smtp.password'          => $s('mail_password', config('mail.mailers.smtp.password')),
                'mail.mailers.smtp.encryption'        => $s('mail_encryption') ?: null,
                'mail.from.address'                   => $s('mail_from_address', config('mail.from.address')),
                'mail.from.name'                      => $s('mail_from_name', config('app.name')),
            ]);
        }

        // ---------------- AI engines ----------------
        config([
            'geo.driver'             => $s('geo_driver', config('geo.driver')),
            'geo.samples_per_prompt' => (int) $s('geo_samples', config('geo.samples_per_prompt')),
            'geo.openai_key'         => $s('openai_key', config('geo.openai_key')),
            'geo.openai_model'       => $s('openai_model', config('geo.openai_model')),
            'geo.perplexity_key'     => $s('perplexity_key', config('geo.perplexity_key')),
            'geo.perplexity_model'   => $s('perplexity_model', config('geo.perplexity_model')),
            'geo.gemini_key'         => $s('gemini_key', config('geo.gemini_key')),
            'geo.gemini_model'       => $s('gemini_model', config('geo.gemini_model')),
            'geo.serp_key'           => $s('serp_key', config('geo.serp_key')),
            'geo.serp_endpoint'      => $s('serp_endpoint', config('geo.serp_endpoint')),
            'geo.gst_percent'        => (int) $s('gst_percent', config('geo.gst_percent')),
            'geo.currency'           => $s('billing_currency', config('geo.currency')),
            'geo.trial_days'         => (int) $s('trial_days', config('geo.trial_days')),
        ]);

        // ---------------- Payments ----------------
        config([
            'services.razorpay.key'            => $s('razorpay_key', config('services.razorpay.key')),
            'services.razorpay.secret'         => $s('razorpay_secret', config('services.razorpay.secret')),
            'services.razorpay.webhook_secret' => $s('razorpay_webhook_secret', config('services.razorpay.webhook_secret')),
            'services.stripe.key'              => $s('stripe_key'),
            'services.stripe.secret'           => $s('stripe_secret'),
            'services.payment_gateway'         => $s('payment_gateway', 'razorpay'),
        ]);

        // ---------------- WhatsApp ----------------
        config([
            'services.whatsapp.provider'    => $s('whatsapp_provider', 'meta'),
            'services.whatsapp.phone_id'    => $s('whatsapp_phone_id'),
            'services.whatsapp.business_id' => $s('whatsapp_business_id'),
            'services.whatsapp.token'       => $s('whatsapp_token'),
            'services.whatsapp.api_url'     => $s('whatsapp_api_url', 'https://graph.facebook.com/v21.0'),
            'services.whatsapp.from'        => $s('whatsapp_from'),
        ]);

        // ---------------- Notification delivery ----------------
        config([
            'notifications.live'             => Setting::bool('notifications_live', false),
            'notifications.email_enabled'    => Setting::bool('notify_email_enabled', true),
            'notifications.whatsapp_enabled' => Setting::bool('notify_whatsapp_enabled', true),
            'notifications.bcc_admin'        => Setting::bool('notify_bcc_admin', false),
            'notifications.support_email'    => $s('support_email'),
        ]);

        // App identity
        if ($name = $s('site_name')) {
            config(['app.name' => $name]);
        }
    }
}
