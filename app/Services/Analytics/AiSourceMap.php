<?php

namespace App\Services\Analytics;

/**
 * Maps a GA4 sessionSource string to a normalized AI engine key.
 *
 * Two things worth knowing about AI referral data, both of which we surface
 * honestly in the UI rather than papering over:
 *
 *  1. GA4 added a native "ai-assistant" channel on 13 May 2026, but it only
 *     recognises a subset of engines (ChatGPT, Gemini, Deepseek, Copilot, Grok)
 *     and is not retroactive. We therefore classify on raw sessionSource, which
 *     works retroactively and covers Claude and Perplexity too.
 *
 *  2. Mobile AI apps frequently strip the referrer header, so a real share of
 *     AI-driven visits lands in GA4 as "(direct)". That traffic is unrecoverable
 *     — we label it dark traffic instead of silently inflating the numbers.
 */
class AiSourceMap
{
    public const ENGINES = [
        'chatgpt' => [
            'label'   => 'ChatGPT',
            'color'   => '#10a37f',
            'sources' => ['chatgpt.com', 'chat.openai.com', 'openai.com', 'oai.azure.com'],
        ],
        'perplexity' => [
            'label'   => 'Perplexity',
            'color'   => '#20808d',
            'sources' => ['perplexity.ai', 'www.perplexity.ai'],
        ],
        'gemini' => [
            'label'   => 'Gemini',
            'color'   => '#4285f4',
            'sources' => ['gemini.google.com', 'bard.google.com'],
        ],
        'copilot' => [
            'label'   => 'Copilot',
            'color'   => '#0078d4',
            'sources' => ['copilot.microsoft.com', 'bing.com/chat', 'edgeservices.bing.com'],
        ],
        'claude' => [
            'label'   => 'Claude',
            'color'   => '#d97757',
            'sources' => ['claude.ai', 'anthropic.com'],
        ],
        'grok' => [
            'label'   => 'Grok',
            'color'   => '#111827',
            'sources' => ['grok.com', 'x.ai'],
        ],
        'other_ai' => [
            'label'   => 'Other AI',
            'color'   => '#8b5cf6',
            'sources' => ['deepseek.com', 'you.com', 'phind.com', 'meta.ai', 'mistral.ai', 'poe.com'],
        ],
    ];

    /** Regex used against GA4 sessionSource to fetch only AI traffic. */
    public static function regex(): string
    {
        $all = [];

        foreach (self::ENGINES as $engine) {
            foreach ($engine['sources'] as $s) {
                $all[] = preg_quote($s, '/');
            }
        }

        return implode('|', $all);
    }

    public static function classify(?string $source): string
    {
        $source = strtolower(trim((string) $source));

        if ($source === '') {
            return 'non_ai';
        }

        foreach (self::ENGINES as $key => $engine) {
            foreach ($engine['sources'] as $needle) {
                if (str_contains($source, $needle)) {
                    return $key;
                }
            }
        }

        return 'non_ai';
    }

    public static function label(string $engine): string
    {
        return self::ENGINES[$engine]['label'] ?? ucfirst(str_replace('_', ' ', $engine));
    }

    public static function color(string $engine): string
    {
        return self::ENGINES[$engine]['color'] ?? '#94a3b8';
    }

    public static function keys(): array
    {
        return array_keys(self::ENGINES);
    }
}
