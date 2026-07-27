<?php

namespace App\Support;

/**
 * Single source of truth for every super-admin-editable setting.
 *
 * Declaring them here (rather than scattering strings across controllers and
 * blades) means adding a new provider key is a one-line change and the admin UI
 * renders it automatically.
 *
 * 'secret' => true  ⇒ encrypted at rest and never echoed back to the browser.
 */
class SettingsRegistry
{
    public static function groups(): array
    {
        return [

            // ---------------------------------------------------------------
            'general' => [
                'label'  => 'General',
                'icon'   => 'cog',
                'fields' => [
                    'site_name'        => ['label' => 'Site name', 'type' => 'text', 'default' => 'Cited'],
                    'site_tagline'     => ['label' => 'Tagline', 'type' => 'text'],
                    'support_email'    => ['label' => 'Support email', 'type' => 'email'],
                    'support_phone'    => ['label' => 'Support phone / WhatsApp', 'type' => 'text', 'hint' => 'E.164 format, e.g. +919876543210'],
                    'meta_description' => ['label' => 'Default meta description', 'type' => 'textarea'],
                    'footer_text'      => ['label' => 'Footer text', 'type' => 'text'],
                    'announcement'     => ['label' => 'Announcement banner', 'type' => 'text', 'hint' => 'Shown site-wide when set. Leave blank to hide.'],
                ],
            ],

            // ---------------------------------------------------------------
            'mail' => [
                'label'  => 'SMTP / Email',
                'icon'   => 'mail',
                'fields' => [
                    'mail_mailer'       => ['label' => 'Driver', 'type' => 'select', 'options' => ['smtp' => 'SMTP', 'log' => 'Log (dev)', 'array' => 'Array (testing)'], 'default' => 'log'],
                    'mail_host'         => ['label' => 'SMTP host', 'type' => 'text', 'placeholder' => 'smtp.gmail.com'],
                    'mail_port'         => ['label' => 'Port', 'type' => 'number', 'placeholder' => '587'],
                    'mail_username'     => ['label' => 'Username', 'type' => 'text'],
                    'mail_password'     => ['label' => 'Password', 'type' => 'password', 'secret' => true],
                    'mail_encryption'   => ['label' => 'Encryption', 'type' => 'select', 'options' => ['tls' => 'TLS', 'ssl' => 'SSL', '' => 'None'], 'default' => 'tls'],
                    'mail_from_address' => ['label' => 'From address', 'type' => 'email', 'placeholder' => 'hello@cited.in'],
                    'mail_from_name'    => ['label' => 'From name', 'type' => 'text'],
                ],
            ],

            // ---------------------------------------------------------------
            'whatsapp' => [
                'label'  => 'WhatsApp',
                'icon'   => 'chat',
                'fields' => [
                    'whatsapp_provider'     => ['label' => 'Provider', 'type' => 'select', 'options' => ['meta' => 'Meta Cloud API', 'twilio' => 'Twilio', 'gupshup' => 'Gupshup', 'interakt' => 'Interakt'], 'default' => 'meta'],
                    'whatsapp_phone_id'     => ['label' => 'Phone number ID', 'type' => 'text', 'hint' => 'Meta Cloud API phone number ID'],
                    'whatsapp_business_id'  => ['label' => 'Business account ID', 'type' => 'text'],
                    'whatsapp_token'        => ['label' => 'Access token', 'type' => 'password', 'secret' => true],
                    'whatsapp_api_url'      => ['label' => 'API base URL', 'type' => 'text', 'default' => 'https://graph.facebook.com/v21.0', 'hint' => 'Override for Gupshup/Interakt/Twilio'],
                    'whatsapp_from'         => ['label' => 'Sender number', 'type' => 'text', 'hint' => 'E.164, e.g. +919876543210'],
                ],
            ],

            // ---------------------------------------------------------------
            'ai' => [
                'label'  => 'AI engine keys',
                'icon'   => 'sparkles',
                'fields' => [
                    'geo_driver'        => ['label' => 'Engine driver', 'type' => 'select', 'options' => ['mock' => 'Mock (no cost, demo data)', 'live' => 'Live (real API calls)'], 'default' => 'mock', 'hint' => 'Live mode spends real money on every sweep.'],
                    'geo_samples'       => ['label' => 'Samples per prompt', 'type' => 'number', 'default' => '2', 'hint' => 'AI answers are non-deterministic. 2 minimum; higher costs more.'],
                    'openai_key'        => ['label' => 'OpenAI API key', 'type' => 'password', 'secret' => true],
                    'openai_model'      => ['label' => 'OpenAI model', 'type' => 'text', 'default' => 'gpt-4o'],
                    'perplexity_key'    => ['label' => 'Perplexity API key', 'type' => 'password', 'secret' => true],
                    'perplexity_model'  => ['label' => 'Perplexity model', 'type' => 'text', 'default' => 'sonar'],
                    'gemini_key'        => ['label' => 'Gemini API key', 'type' => 'password', 'secret' => true],
                    'gemini_model'      => ['label' => 'Gemini model', 'type' => 'text', 'default' => 'gemini-2.0-flash'],
                    'serp_key'          => ['label' => 'SERP provider key', 'type' => 'password', 'secret' => true, 'hint' => 'For Google AI Overviews — DataForSEO, Serper, SearchApi.'],
                    'serp_endpoint'     => ['label' => 'SERP endpoint', 'type' => 'text', 'default' => 'https://google.serper.dev/search'],
                ],
            ],

            // ---------------------------------------------------------------
            'payment' => [
                'label'  => 'Payment gateway',
                'icon'   => 'card',
                'fields' => [
                    'payment_gateway'          => ['label' => 'Gateway', 'type' => 'select', 'options' => ['razorpay' => 'Razorpay', 'stripe' => 'Stripe'], 'default' => 'razorpay'],
                    'razorpay_key'             => ['label' => 'Razorpay key ID', 'type' => 'text'],
                    'razorpay_secret'          => ['label' => 'Razorpay key secret', 'type' => 'password', 'secret' => true],
                    'razorpay_webhook_secret'  => ['label' => 'Razorpay webhook secret', 'type' => 'password', 'secret' => true],
                    'stripe_key'               => ['label' => 'Stripe publishable key', 'type' => 'text'],
                    'stripe_secret'            => ['label' => 'Stripe secret key', 'type' => 'password', 'secret' => true],
                    'gst_percent'              => ['label' => 'GST %', 'type' => 'number', 'default' => '18'],
                    'billing_currency'         => ['label' => 'Currency', 'type' => 'select', 'options' => ['INR' => 'INR (₹)', 'USD' => 'USD ($)'], 'default' => 'INR'],
                    'trial_days'               => ['label' => 'Trial length (days)', 'type' => 'number', 'default' => '14'],
                ],
            ],

            // ---------------------------------------------------------------
            'notifications' => [
                'label'  => 'Notification delivery',
                'icon'   => 'bell',
                'fields' => [
                    'notifications_live' => [
                        'label'   => 'Delivery mode',
                        'type'    => 'select',
                        'options' => ['0' => 'Simulate (log only — safe for development)', '1' => 'Live (actually send)'],
                        'default' => '0',
                        'hint'    => 'While simulating, nothing leaves the server. Every message is logged and shown with a banner so you can verify content before going live.',
                    ],
                    'notify_email_enabled'    => ['label' => 'Email channel', 'type' => 'select', 'options' => ['1' => 'Enabled', '0' => 'Disabled'], 'default' => '1'],
                    'notify_whatsapp_enabled' => ['label' => 'WhatsApp channel', 'type' => 'select', 'options' => ['1' => 'Enabled', '0' => 'Disabled'], 'default' => '1'],
                    'notify_test_recipient'   => ['label' => 'Test recipient email', 'type' => 'email', 'hint' => 'Used by the "Send test" buttons.'],
                    'notify_test_phone'       => ['label' => 'Test recipient phone', 'type' => 'text', 'hint' => 'E.164 format.'],
                    'notify_bcc_admin'        => ['label' => 'BCC all mail to support email', 'type' => 'select', 'options' => ['0' => 'No', '1' => 'Yes'], 'default' => '0'],
                ],
            ],
        ];
    }

    /** Flat map of key => field definition. */
    public static function fields(): array
    {
        $out = [];

        foreach (self::groups() as $groupKey => $group) {
            foreach ($group['fields'] as $key => $def) {
                $out[$key] = $def + ['group' => $groupKey];
            }
        }

        return $out;
    }

    public static function isSecret(string $key): bool
    {
        return (bool) (self::fields()[$key]['secret'] ?? false);
    }

    public static function defaults(): array
    {
        $out = [];

        foreach (self::fields() as $key => $def) {
            if (isset($def['default'])) {
                $out[$key] = $def['default'];
            }
        }

        return $out;
    }
}
