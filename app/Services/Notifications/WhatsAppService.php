<?php

namespace App\Services\Notifications;

use Illuminate\Support\Facades\Http;

/**
 * Multi-provider WhatsApp sender.
 *
 * Meta Cloud API is the default; Twilio, Gupshup and Interakt are common in the
 * Indian market so all four are supported behind one interface. Swapping
 * providers is a settings change, not a code change.
 */
class WhatsAppService
{
    public function configured(): bool
    {
        return match (config('services.whatsapp.provider', 'meta')) {
            'twilio'  => (bool) (config('services.whatsapp.token') && config('services.whatsapp.business_id')),
            default   => (bool) (config('services.whatsapp.token') && config('services.whatsapp.phone_id')),
        };
    }

    /**
     * Normalize to E.164 without the '+' (what most APIs expect).
     * Indian 10-digit numbers get the 91 country code applied.
     */
    public function normalizeNumber(?string $raw): ?string
    {
        if (! $raw) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        // Strip Indian trunk prefix: 0 98xxx -> 98xxx
        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        // Bare Indian mobile
        if (strlen($digits) === 10 && in_array($digits[0], ['6', '7', '8', '9'], true)) {
            $digits = '91'.$digits;
        }

        // 00 international prefix
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        return (strlen($digits) >= 10 && strlen($digits) <= 15) ? $digits : null;
    }

    /**
     * @return string|null provider message id
     */
    public function send(string $to, string $body, ?string $templateName = null, array $data = []): ?string
    {
        if (! $this->configured()) {
            throw new \RuntimeException('WhatsApp is not configured. Add credentials in Settings → WhatsApp.');
        }

        return match (config('services.whatsapp.provider', 'meta')) {
            'twilio'  => $this->viaTwilio($to, $body),
            'gupshup' => $this->viaGupshup($to, $body),
            'interakt'=> $this->viaInterakt($to, $body, $templateName),
            default   => $this->viaMeta($to, $body, $templateName, $data),
        };
    }

    protected function viaMeta(string $to, string $body, ?string $templateName, array $data): ?string
    {
        $url = rtrim(config('services.whatsapp.api_url'), '/')
            .'/'.config('services.whatsapp.phone_id').'/messages';

        // Outside the 24-hour customer service window Meta only permits
        // pre-approved templates, so prefer one when the template declares it.
        $payload = $templateName
            ? [
                'messaging_product' => 'whatsapp',
                'to'                => $to,
                'type'              => 'template',
                'template'          => [
                    'name'     => $templateName,
                    'language' => ['code' => 'en'],
                    'components' => [[
                        'type'       => 'body',
                        'parameters' => [['type' => 'text', 'text' => mb_substr($body, 0, 1024)]],
                    ]],
                ],
            ]
            : [
                'messaging_product' => 'whatsapp',
                'to'                => $to,
                'type'              => 'text',
                'text'              => ['preview_url' => true, 'body' => mb_substr($body, 0, 4096)],
            ];

        $res = Http::withToken(config('services.whatsapp.token'))
            ->timeout(30)->retry(2, 1000, throw: false)
            ->post($url, $payload);

        if ($res->failed()) {
            throw new \RuntimeException('Meta API error: '.$res->status().' '.$res->body());
        }

        return $res->json('messages.0.id');
    }

    protected function viaTwilio(string $to, string $body): ?string
    {
        $sid   = config('services.whatsapp.business_id');   // Account SID
        $token = config('services.whatsapp.token');         // Auth token
        $from  = $this->normalizeNumber(config('services.whatsapp.from'));

        $res = Http::withBasicAuth($sid, $token)
            ->timeout(30)->retry(2, 1000, throw: false)
            ->asForm()
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'From' => 'whatsapp:+'.$from,
                'To'   => 'whatsapp:+'.$to,
                'Body' => mb_substr($body, 0, 1600),
            ]);

        if ($res->failed()) {
            throw new \RuntimeException('Twilio error: '.$res->status().' '.$res->body());
        }

        return $res->json('sid');
    }

    protected function viaGupshup(string $to, string $body): ?string
    {
        $res = Http::withHeaders(['apikey' => config('services.whatsapp.token')])
            ->timeout(30)->retry(2, 1000, throw: false)
            ->asForm()
            ->post('https://api.gupshup.io/wa/api/v1/msg', [
                'channel'     => 'whatsapp',
                'source'      => $this->normalizeNumber(config('services.whatsapp.from')),
                'destination' => $to,
                'message'     => json_encode(['type' => 'text', 'text' => $body]),
                'src.name'    => config('services.whatsapp.business_id'),
            ]);

        if ($res->failed()) {
            throw new \RuntimeException('Gupshup error: '.$res->status().' '.$res->body());
        }

        return $res->json('messageId');
    }

    protected function viaInterakt(string $to, string $body, ?string $templateName): ?string
    {
        $res = Http::withHeaders([
                'Authorization' => 'Basic '.config('services.whatsapp.token'),
            ])
            ->timeout(30)->retry(2, 1000, throw: false)
            ->post('https://api.interakt.ai/v1/public/message/', [
                'countryCode'  => '+91',
                'phoneNumber'  => substr($to, 2),
                'type'         => $templateName ? 'Template' : 'Text',
                'data'         => $templateName
                    ? ['message' => $body, 'template' => ['name' => $templateName, 'languageCode' => 'en']]
                    : ['message' => $body],
            ]);

        if ($res->failed()) {
            throw new \RuntimeException('Interakt error: '.$res->status().' '.$res->body());
        }

        return $res->json('id');
    }

    /** Best-effort connectivity check for the admin "Test connection" button. */
    public function verify(): bool
    {
        if (! $this->configured()) {
            throw new \RuntimeException('WhatsApp credentials are incomplete.');
        }

        if (config('services.whatsapp.provider') !== 'meta') {
            return true; // other providers have no cheap read endpoint
        }

        $url = rtrim(config('services.whatsapp.api_url'), '/').'/'.config('services.whatsapp.phone_id');

        $res = Http::withToken(config('services.whatsapp.token'))->timeout(20)->get($url);

        if ($res->failed()) {
            throw new \RuntimeException('Meta rejected the credentials: '.$res->body());
        }

        return true;
    }
}
