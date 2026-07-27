<?php

namespace App\Services\Analytics;

use App\Models\AiLandingPage;
use App\Models\AiTrafficDaily;
use App\Models\Ga4Connection;
use App\Models\Project;
use Illuminate\Support\Facades\Log;

/**
 * Pulls AI referral sessions, conversions and revenue from GA4 into local
 * rollups — this is what closes the loop from "we improved the score" to
 * "it produced pipeline", and it is the single biggest defence against the
 * month-four churn that kills AI-visibility tools.
 */
class Ga4SyncService
{
    public function __construct(protected DemoTrafficGenerator $demo) {}

    /**
     * @return array{days:int, sessions:int, conversions:int, revenue:float}
     */
    public function sync(Project $project, int $days = 30): array
    {
        $connection = $project->ga4Connection;

        if (! $connection || ! $connection->is_active) {
            throw new \RuntimeException('No active GA4 connection for this brand.');
        }

        // Demo mode: no credentials means we generate plausible traffic so the
        // whole revenue-attribution UI can be exercised without a live property.
        if (! $connection->credentials()) {
            return $this->demo->generate($project, $days);
        }

        try {
            $result = $this->pullLive($project, $connection, $days);

            $connection->update(['last_synced_at' => now(), 'last_error' => null]);

            return $result;
        } catch (\Throwable $e) {
            Log::error('GA4 sync failed', ['project' => $project->id, 'error' => $e->getMessage()]);

            $connection->update(['last_error' => $e->getMessage()]);

            throw $e;
        }
    }

    protected function pullLive(Project $project, Ga4Connection $connection, int $days): array
    {
        $client = Ga4Client::fromJson($connection->service_account_json);
        $property = $connection->property_id;

        $range = [['startDate' => "{$days}daysAgo", 'endDate' => 'today']];

        // ---- 1. Traffic by date × source ----
        $rows = $client->runReport($property, [
            'dateRanges' => $range,
            'dimensions' => [['name' => 'date'], ['name' => 'sessionSource']],
            'metrics'    => [
                ['name' => 'sessions'],
                ['name' => 'engagedSessions'],
                ['name' => 'conversions'],
                ['name' => 'totalRevenue'],
                ['name' => 'averageSessionDuration'],
            ],
            'limit' => 100000,
        ]);

        $totals = ['sessions' => 0, 'conversions' => 0, 'revenue' => 0.0];
        $dates = [];

        foreach ($rows as $row) {
            $rawDate = $row['dimensions']['date'] ?? null;
            $source  = $row['dimensions']['sessionSource'] ?? '(direct)';

            if (! $rawDate) {
                continue;
            }

            $date = substr($rawDate, 0, 4).'-'.substr($rawDate, 4, 2).'-'.substr($rawDate, 6, 2);
            $engine = AiSourceMap::classify($source);

            $sessions    = (int) ($row['metrics']['sessions'] ?? 0);
            $engaged     = (int) ($row['metrics']['engagedSessions'] ?? 0);
            $conversions = (int) ($row['metrics']['conversions'] ?? 0);
            $revenue     = (float) ($row['metrics']['totalRevenue'] ?? 0);
            $duration    = (float) ($row['metrics']['averageSessionDuration'] ?? 0);

            // Store non-AI as a single aggregate row so we can compute the
            // AI share of total traffic without keeping every referrer.
            $storeSource = $engine === 'non_ai' ? 'all_other' : $source;

            $existing = AiTrafficDaily::firstOrNew([
                'project_id' => $project->id,
                'date'       => $date,
                'engine'     => $engine,
                'source'     => $storeSource,
            ]);

            if ($engine === 'non_ai' && $existing->exists) {
                $existing->sessions        += $sessions;
                $existing->engaged_sessions += $engaged;
                $existing->conversions     += $conversions;
                $existing->revenue         += $revenue;
            } else {
                $existing->sessions               = $sessions;
                $existing->engaged_sessions       = $engaged;
                $existing->conversions            = $conversions;
                $existing->revenue                = $revenue;
                $existing->avg_engagement_seconds = $duration;
            }

            $existing->save();

            if ($engine !== 'non_ai') {
                $totals['sessions']    += $sessions;
                $totals['conversions'] += $conversions;
                $totals['revenue']     += $revenue;
                $dates[$date] = true;
            }
        }

        // ---- 2. Landing pages, AI sources only ----
        $pageRows = $client->runReport($property, [
            'dateRanges' => $range,
            'dimensions' => [['name' => 'date'], ['name' => 'sessionSource'], ['name' => 'landingPage']],
            'metrics'    => [['name' => 'sessions'], ['name' => 'conversions'], ['name' => 'totalRevenue']],
            'dimensionFilter' => [
                'filter' => [
                    'fieldName'  => 'sessionSource',
                    'stringFilter' => [
                        'matchType' => 'FULL_REGEXP',
                        'value'     => AiSourceMap::regex(),
                        'caseSensitive' => false,
                    ],
                ],
            ],
            'limit' => 50000,
        ]);

        foreach ($pageRows as $row) {
            $rawDate = $row['dimensions']['date'] ?? null;

            if (! $rawDate) {
                continue;
            }

            $date = substr($rawDate, 0, 4).'-'.substr($rawDate, 4, 2).'-'.substr($rawDate, 6, 2);
            $engine = AiSourceMap::classify($row['dimensions']['sessionSource'] ?? '');

            if ($engine === 'non_ai') {
                continue;
            }

            AiLandingPage::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'date'       => $date,
                    'engine'     => $engine,
                    'path'       => substr($row['dimensions']['landingPage'] ?? '/', 0, 500),
                ],
                [
                    'sessions'    => (int) ($row['metrics']['sessions'] ?? 0),
                    'conversions' => (int) ($row['metrics']['conversions'] ?? 0),
                    'revenue'     => (float) ($row['metrics']['totalRevenue'] ?? 0),
                ]
            );
        }

        return [
            'days'        => count($dates),
            'sessions'    => $totals['sessions'],
            'conversions' => $totals['conversions'],
            'revenue'     => round($totals['revenue'], 2),
        ];
    }
}
