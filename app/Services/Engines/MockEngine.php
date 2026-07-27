<?php

namespace App\Services\Engines;

use App\Models\Project;

/**
 * Deterministic offline engine used for local dev, demos and seeding.
 *
 * It fabricates realistic Indian-market answers so the whole pipeline
 * (extraction -> scoring -> actions) can be exercised without spending
 * a rupee on provider calls. Set GEO_DRIVER=live to use real adapters.
 */
class MockEngine implements EngineAdapter
{
    public function __construct(
        protected string $engineKey = 'chatgpt',
        protected string $engineLabel = 'ChatGPT',
    ) {}

    public function key(): string
    {
        return $this->engineKey;
    }

    public function label(): string
    {
        return $this->engineLabel;
    }

    public function run(string $prompt, array $options = []): array
    {
        $project = $options['project'] ?? null;
        $seed = crc32($prompt.$this->engineKey.($options['sample'] ?? 1));
        mt_srand($seed);

        $brands = $this->brandPool($project);
        shuffle($brands);
        $picked = array_slice($brands, 0, mt_rand(3, 5));

        $lines = [];
        foreach ($picked as $i => $b) {
            $n = $i + 1;
            $lines[] = "{$n}. **{$b}** — ".$this->blurb($b);
        }

        $answer = "Here are some strong options:\n\n".implode("\n", $lines);

        return [
            'answer'    => $answer,
            'citations' => $this->citations($project, $picked),
            'cost_usd'  => 0.0,
        ];
    }

    protected function brandPool(?Project $project): array
    {
        $pool = [];

        if ($project) {
            // The tracked brand appears only ~40% of the time — that low
            // presence rate is the whole point the product exists to reveal.
            if (mt_rand(1, 100) <= 40) {
                $pool[] = $project->brand_name;
            }
            foreach ($project->competitors as $c) {
                $pool[] = $c->name;
            }
        }

        $filler = ['Minimalist', 'The Derma Co', 'Dot & Key', 'Foxtale', 'Pilgrim', 'Plum', 'Mamaearth', 'Deconstruct'];

        foreach ($filler as $f) {
            if (! in_array($f, $pool, true)) {
                $pool[] = $f;
            }
        }

        return $pool;
    }

    protected function blurb(string $brand): string
    {
        $opts = [
            'widely recommended for daily use and well reviewed on marketplaces.',
            'popular for its lightweight texture and value for money.',
            'frequently mentioned in community threads for consistent results.',
            'a dermatologist-favoured pick with strong ingredient transparency.',
            'good budget option with high repeat-purchase rates.',
        ];

        return $opts[crc32($brand) % count($opts)];
    }

    protected function citations(?Project $project, array $picked): array
    {
        // Mirrors the real-world India distribution: ~4% owned, ~96% third-party.
        $pool = [
            ['url' => 'https://www.amazon.in/s?k=best+serum', 'context' => 'Amazon listing'],
            ['url' => 'https://www.nykaa.com/skin/serums/c/8377', 'context' => 'Nykaa category page'],
            ['url' => 'https://www.reddit.com/r/IndianSkincareAddicts/comments/xyz', 'context' => 'Reddit thread'],
            ['url' => 'https://www.youtube.com/watch?v=demo123', 'context' => 'YouTube review'],
            ['url' => 'https://www.flipkart.com/search?q=serum', 'context' => 'Flipkart listing'],
            ['url' => 'https://www.myntra.com/serum', 'context' => 'Myntra listing'],
            ['url' => 'https://www.healthline.com/nutrition/vitamin-c', 'context' => 'Editorial'],
            ['url' => 'https://www.quora.com/best-serum-india', 'context' => 'Quora answer'],
            ['url' => 'https://www.ajio.com/s/skincare', 'context' => 'Ajio listing'],
        ];

        shuffle($pool);
        $out = array_slice($pool, 0, mt_rand(4, 7));

        // Occasionally the brand's own domain sneaks in — rarely, by design.
        if ($project && mt_rand(1, 100) <= 12) {
            $out[] = ['url' => 'https://'.$project->domain.'/products', 'context' => 'Brand site'];
        }

        return $out;
    }
}
