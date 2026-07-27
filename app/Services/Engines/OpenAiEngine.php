<?php

namespace App\Services\Engines;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * ChatGPT surface via the OpenAI Responses API with the web_search tool.
 *
 * NOTE ON FIDELITY: this approximates the consumer ChatGPT UI, it does not
 * scrape it. Say so publicly in your methodology page — being explicit here
 * is a trust differentiator versus competitors who stay vague.
 */
class OpenAiEngine implements EngineAdapter
{
    public function key(): string
    {
        return 'chatgpt';
    }

    public function label(): string
    {
        return 'ChatGPT';
    }

    public function run(string $prompt, array $options = []): array
    {
        $key = config('geo.openai_key');

        if (! $key) {
            throw new \RuntimeException('OPENAI_API_KEY is not configured.');
        }

        $response = Http::withToken($key)
            ->timeout(90)
            ->retry(2, 2000, throw: false)
            ->post('https://api.openai.com/v1/responses', [
                'model' => config('geo.openai_model', 'gpt-4o'),
                'input' => $prompt,
                'tools' => [['type' => 'web_search']],
            ]);

        if ($response->failed()) {
            Log::warning('OpenAiEngine failed', ['body' => $response->body()]);
            throw new \RuntimeException('OpenAI request failed: '.$response->status());
        }

        $json = $response->json();

        return [
            'answer'    => $this->extractText($json),
            'citations' => $this->extractCitations($json),
            'cost_usd'  => $this->estimateCost($json),
        ];
    }

    protected function extractText(array $json): string
    {
        if (! empty($json['output_text'])) {
            return is_array($json['output_text'])
                ? implode("\n", $json['output_text'])
                : (string) $json['output_text'];
        }

        $buf = '';
        foreach ($json['output'] ?? [] as $item) {
            foreach ($item['content'] ?? [] as $c) {
                $buf .= $c['text'] ?? '';
            }
        }

        return $buf;
    }

    protected function extractCitations(array $json): array
    {
        $out = [];

        foreach ($json['output'] ?? [] as $item) {
            foreach ($item['content'] ?? [] as $c) {
                foreach ($c['annotations'] ?? [] as $a) {
                    if (! empty($a['url'])) {
                        $out[] = ['url' => $a['url'], 'context' => $a['title'] ?? null];
                    }
                }
            }
        }

        return $out;
    }

    protected function estimateCost(array $json): float
    {
        $in  = $json['usage']['input_tokens']  ?? 0;
        $out = $json['usage']['output_tokens'] ?? 0;

        // Rough blended estimate; tune per model in config/geo.php.
        return round(($in * 0.0000025) + ($out * 0.00001), 6);
    }
}
