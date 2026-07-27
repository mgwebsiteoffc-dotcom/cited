<?php

namespace App\Services\Engines;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Perplexity returns inline citations natively, which makes it the highest
 * signal-to-noise engine for citation-share analysis.
 */
class PerplexityEngine implements EngineAdapter
{
    public function key(): string
    {
        return 'perplexity';
    }

    public function label(): string
    {
        return 'Perplexity';
    }

    public function run(string $prompt, array $options = []): array
    {
        $key = config('geo.perplexity_key');

        if (! $key) {
            throw new \RuntimeException('PERPLEXITY_API_KEY is not configured.');
        }

        $response = Http::withToken($key)
            ->timeout(90)
            ->retry(2, 2000, throw: false)
            ->post('https://api.perplexity.ai/chat/completions', [
                'model'    => config('geo.perplexity_model', 'sonar'),
                'messages' => [['role' => 'user', 'content' => $prompt]],
            ]);

        if ($response->failed()) {
            Log::warning('PerplexityEngine failed', ['body' => $response->body()]);
            throw new \RuntimeException('Perplexity request failed: '.$response->status());
        }

        $json = $response->json();
        $text = $json['choices'][0]['message']['content'] ?? '';

        $citations = [];
        foreach ($json['citations'] ?? [] as $url) {
            $citations[] = ['url' => $url, 'context' => null];
        }
        foreach ($json['search_results'] ?? [] as $r) {
            if (! empty($r['url'])) {
                $citations[] = ['url' => $r['url'], 'context' => $r['title'] ?? null];
            }
        }

        return [
            'answer'    => $text,
            'citations' => $citations,
            'cost_usd'  => 0.005,
        ];
    }
}
