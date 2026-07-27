<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Driver
    |--------------------------------------------------------------------------
    | "mock" runs the whole pipeline offline with deterministic fake answers —
    | ideal for dev, demos and seeding. "live" hits real providers.
    */
    'driver' => env('GEO_DRIVER', 'mock'),

    /*
    |--------------------------------------------------------------------------
    | Engines
    |--------------------------------------------------------------------------
    */
    'engines' => [
        'chatgpt' => [
            'label'   => 'ChatGPT',
            'adapter' => \App\Services\Engines\OpenAiEngine::class,
            'color'   => '#10a37f',
        ],
        'perplexity' => [
            'label'   => 'Perplexity',
            'adapter' => \App\Services\Engines\PerplexityEngine::class,
            'color'   => '#20808d',
        ],
        'gemini' => [
            'label'   => 'Gemini',
            'adapter' => \App\Services\Engines\GeminiEngine::class,
            'color'   => '#4285f4',
        ],
        'google_aio' => [
            'label'   => 'Google AI Overviews',
            'adapter' => \App\Services\Engines\GoogleAioEngine::class,
            'color'   => '#ea4335',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Sampling
    |--------------------------------------------------------------------------
    | AI answers are non-deterministic. Never report a single reading as fact.
    */
    'samples_per_prompt' => env('GEO_SAMPLES', 2),

    /*
    |--------------------------------------------------------------------------
    | Provider credentials
    |--------------------------------------------------------------------------
    */
    'openai_key'      => env('OPENAI_API_KEY'),
    'openai_model'    => env('OPENAI_MODEL', 'gpt-4o'),
    'perplexity_key'  => env('PERPLEXITY_API_KEY'),
    'perplexity_model'=> env('PERPLEXITY_MODEL', 'sonar'),
    'gemini_key'      => env('GEMINI_API_KEY'),
    'gemini_model'    => env('GEMINI_MODEL', 'gemini-2.0-flash'),
    'serp_key'        => env('SERP_PROVIDER_KEY'),
    'serp_endpoint'   => env('SERP_ENDPOINT', 'https://google.serper.dev/search'),

    /*
    |--------------------------------------------------------------------------
    | Billing
    |--------------------------------------------------------------------------
    */
    'currency'    => env('BILLING_CURRENCY', 'INR'),
    'gst_percent' => (int) env('GST_PERCENT', 18),
    'trial_days'  => (int) env('TRIAL_DAYS', 14),
];
