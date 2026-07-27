<?php

namespace App\Services\Engines;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Gemini with Google Search grounding — the closest programmatic proxy for
 * what a Gemini user sees.
 */
class GeminiEngine implements EngineAdapter
{
    public function key(): string
    {
        return 'gemini';
    }

    public function label(): string
    {
        return 'Gemini';
    }

    public function run(string $prompt, array $options = []): array
    {
        $key = config('geo.gemini_key');

        if (! $key) {
            throw new \RuntimeException('GEMINI_API_KEY is not configured.');
        }

        $model = config('geo.gemini_model', 'gemini-2.0-flash');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $response = Http::timeout(90)
            ->retry(2, 2000, throw: false)
            ->withHeaders(['x-goog-api-key' => $key])
            ->post($url, [
                'contents' => [['parts' => [['text' => $prompt]]]],
                'tools'    => [['google_search' => new \stdClass]],
            ]);

        if ($response->failed()) {
            Log::warning('GeminiEngine failed', ['body' => $response->body()]);
            throw new \RuntimeException('Gemini request failed: '.$response->status());
        }

        $json = $response->json();
        $candidate = $json['candidates'][0] ?? [];

        $text = '';
        foreach ($candidate['content']['parts'] ?? [] as $p) {
            $text .= $p['text'] ?? '';
        }

        $citations = [];
        foreach ($candidate['groundingMetadata']['groundingChunks'] ?? [] as $chunk) {
            if (! empty($chunk['web']['uri'])) {
                $citations[] = [
                    'url'     => $chunk['web']['uri'],
                    'context' => $chunk['web']['title'] ?? null,
                ];
            }
        }

        return [
            'answer'    => $text,
            'citations' => $citations,
            'cost_usd'  => 0.003,
        ];
    }
}
