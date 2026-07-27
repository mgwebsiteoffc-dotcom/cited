<?php

namespace App\Services\Engines;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Google AI Overviews via a SERP API provider (DataForSEO / Serper / SearchApi).
 *
 * Configure the endpoint in config/geo.php so you can swap providers in an
 * afternoon when one raises prices or degrades — this is the single most
 * volatile dependency in the stack.
 */
class GoogleAioEngine implements EngineAdapter
{
    public function key(): string
    {
        return 'google_aio';
    }

    public function label(): string
    {
        return 'Google AI Overviews';
    }

    public function run(string $prompt, array $options = []): array
    {
        $key = config('geo.serp_key');
        $endpoint = config('geo.serp_endpoint');

        if (! $key || ! $endpoint) {
            throw new \RuntimeException('SERP provider is not configured.');
        }

        $response = Http::timeout(90)
            ->retry(2, 2000, throw: false)
            ->withHeaders(['X-API-KEY' => $key])
            ->post($endpoint, [
                'q'   => $prompt,
                'gl'  => strtolower($options['country'] ?? 'in'),
                'hl'  => 'en',
                'location' => $options['city'] ?? null,
            ]);

        if ($response->failed()) {
            Log::warning('GoogleAioEngine failed', ['body' => $response->body()]);
            throw new \RuntimeException('SERP request failed: '.$response->status());
        }

        $json = $response->json();

        // Providers differ in shape; normalize the common variants.
        $aio = $json['aiOverview'] ?? $json['ai_overview'] ?? [];

        $text = $aio['text']
            ?? $aio['snippet']
            ?? (is_array($aio['textBlocks'] ?? null) ? $this->flattenBlocks($aio['textBlocks']) : '');

        $citations = [];
        foreach (($aio['references'] ?? $aio['sources'] ?? []) as $ref) {
            $url = $ref['link'] ?? $ref['url'] ?? null;
            if ($url) {
                $citations[] = ['url' => $url, 'context' => $ref['title'] ?? null];
            }
        }

        return [
            'answer'    => is_string($text) ? $text : '',
            'citations' => $citations,
            'cost_usd'  => 0.003,
        ];
    }

    protected function flattenBlocks(array $blocks): string
    {
        $buf = '';
        foreach ($blocks as $b) {
            $buf .= ($b['snippet'] ?? $b['text'] ?? '')."\n";
            if (! empty($b['list'])) {
                foreach ($b['list'] as $li) {
                    $buf .= '- '.($li['snippet'] ?? $li['title'] ?? '')."\n";
                }
            }
        }

        return trim($buf);
    }
}
