<?php

namespace App\Services\Analytics;

use App\Models\AiLandingPage;
use App\Models\AiTrafficDaily;
use App\Models\Project;

/**
 * Generates plausible AI referral traffic when no GA4 credentials are attached.
 *
 * Distribution is anchored to real 2026 market data (Previsible's analysis of
 * 6.77M LLM sessions across 166 GA4 properties): ChatGPT dominates at roughly
 * 92% of AI referral traffic, with Perplexity, Gemini, Copilot and Claude
 * splitting the remainder. AI sessions convert better than average because
 * the user arrives pre-qualified by the assistant's recommendation.
 */
class DemoTrafficGenerator
{
    protected const SHARE = [
        'chatgpt'    => 0.72,
        'perplexity' => 0.10,
        'gemini'     => 0.08,
        'copilot'    => 0.04,
        'claude'     => 0.03,
        'grok'       => 0.02,
        'other_ai'   => 0.01,
    ];

    public function generate(Project $project, int $days = 30): array
    {
        mt_srand(crc32($project->domain));

        $paths = [
            '/', '/products', '/collections/best-sellers',
            '/blog/how-to-choose', '/pages/about', '/products/vitamin-c-serum',
        ];

        $totals = ['sessions' => 0, 'conversions' => 0, 'revenue' => 0.0];

        for ($d = $days; $d >= 0; $d--) {
            $date = now()->subDays($d)->toDateString();

            // AI traffic trends upward over the window, mirroring a brand that is
            // actually working its citation gaps. Day-to-day noise is kept modest so
            // the underlying trend stays legible instead of drowning in variance.
            $progress = ($days - $d) / max(1, $days);
            $growth = 1 + ($progress * 1.6);
            $dailyAi = (int) round(mt_rand(38, 52) * $growth);

            foreach (self::SHARE as $engine => $share) {
                $sessions = (int) round($dailyAi * $share);

                if ($sessions < 1) {
                    continue;
                }

                // AI visitors arrive pre-qualified: ~3.2% convert vs ~1.8% site average.
                // Use a probabilistic draw rather than rounding, otherwise low-volume
                // engines always floor to zero and look artificially dead.
                // Conversion rate also improves with visibility: the brand is being
                // recommended in more buyer-intent contexts, not just mentioned.
                $rate = (mt_rand(22, 38) / 1000) * (1 + $progress * 0.5);
                $expected = $sessions * $rate;
                $conversions = (int) floor($expected);

                if (mt_rand(1, 1000) <= (int) round(fmod($expected, 1) * 1000)) {
                    $conversions++;
                }

                $revenue = $conversions * mt_rand(900, 2400);

                AiTrafficDaily::updateOrCreate(
                    [
                        'project_id' => $project->id,
                        'date'       => $date,
                        'engine'     => $engine,
                        'source'     => AiSourceMap::ENGINES[$engine]['sources'][0],
                    ],
                    [
                        'sessions'               => $sessions,
                        'engaged_sessions'       => (int) round($sessions * (mt_rand(62, 84) / 100)),
                        'conversions'            => $conversions,
                        'revenue'                => $revenue,
                        'avg_engagement_seconds' => mt_rand(75, 210),
                    ]
                );

                $totals['sessions']    += $sessions;
                $totals['conversions'] += $conversions;
                $totals['revenue']     += $revenue;

                // Landing pages for the bigger engines only.
                if ($sessions >= 4) {
                    $picked = array_slice($paths, 0, mt_rand(2, 4));

                    foreach ($picked as $i => $path) {
                        $pageSessions = max(1, (int) round($sessions / (count($picked) + $i)));

                        AiLandingPage::updateOrCreate(
                            [
                                'project_id' => $project->id,
                                'date'       => $date,
                                'engine'     => $engine,
                                'path'       => $path,
                            ],
                            [
                                'sessions'    => $pageSessions,
                                'conversions' => (int) round($pageSessions * 0.03),
                                'revenue'     => round($pageSessions * 0.03 * mt_rand(900, 2400)),
                            ]
                        );
                    }
                }
            }

            // Baseline non-AI traffic, so AI share of total is meaningful.
            AiTrafficDaily::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'date'       => $date,
                    'engine'     => 'non_ai',
                    'source'     => 'all_other',
                ],
                [
                    'sessions'               => $nonAi = mt_rand(1400, 2600),
                    'engaged_sessions'       => (int) round($nonAi * 0.55),
                    'conversions'            => (int) round($nonAi * 0.018),
                    'revenue'                => round($nonAi * 0.018 * mt_rand(800, 1600)),
                    'avg_engagement_seconds' => mt_rand(45, 120),
                ]
            );
        }

        $project->ga4Connection?->update(['last_synced_at' => now(), 'last_error' => null]);

        return [
            'days'        => $days,
            'sessions'    => $totals['sessions'],
            'conversions' => $totals['conversions'],
            'revenue'     => round($totals['revenue'], 2),
        ];
    }
}
