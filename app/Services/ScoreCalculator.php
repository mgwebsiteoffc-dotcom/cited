<?php

namespace App\Services;

use App\Models\CompetitorMetricDaily;
use App\Models\MetricDaily;
use App\Models\Project;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Computes the published AI Visibility metrics.
 *
 *   AIV = 100 × ( 0.35·PresenceRate + 0.30·PositionWeightedSoV
 *               + 0.20·CitationShare + 0.15·SentimentIndex )
 *
 * The weights are public and must never quietly change — a score that silently
 * redefines itself destroys the trust the whole product is sold on.
 */
class ScoreCalculator
{
    public const W_PRESENCE  = 0.35;
    public const W_PW_SOV    = 0.30;
    public const W_CITATION  = 0.20;
    public const W_SENTIMENT = 0.15;

    /**
     * Roll up every run for a project on a given date, per engine and overall.
     */
    public function rollup(Project $project, ?Carbon $date = null): void
    {
        $date = $date ?: now();
        $day = $date->toDateString();

        $engines = array_keys(config('geo.engines'));

        foreach ($engines as $engine) {
            $this->rollupFor($project, $day, $engine);
        }

        $this->rollupFor($project, $day, 'all');
        $this->rollupCompetitors($project, $day);

        $latest = $project->metrics()->where('engine', 'all')->where('date', $day)->first();

        if ($latest) {
            $project->forceFill(['latest_aiv' => $latest->aiv, 'last_run_at' => now()])->save();
        }
    }

    protected function rollupFor(Project $project, string $day, string $engine): void
    {
        $runQuery = $project->runs()
            ->where('status', 'done')
            ->whereDate('run_at', $day);

        if ($engine !== 'all') {
            $runQuery->where('engine', $engine);
        }

        $runIds = $runQuery->pluck('id');
        $totalRuns = $runIds->count();

        if ($totalRuns === 0) {
            return;
        }

        $mentions = DB::table('mentions')->whereIn('run_id', $runIds)->get();

        // --- Presence rate: % of runs naming the brand ---
        $brandRunIds = $mentions->where('is_brand', 1)->pluck('run_id')->unique();
        $presence = round(($brandRunIds->count() / $totalRuns) * 100, 2);

        // --- Share of voice: brand mentions vs all brand mentions ---
        $allMentions = $mentions->count();
        $brandMentions = $mentions->where('is_brand', 1)->count();
        $sov = $allMentions > 0 ? round(($brandMentions / $allMentions) * 100, 2) : 0.0;

        // --- Position-weighted SoV: 1/log2(pos+1), rewards being named first ---
        $brandWeight = 0.0;
        $totalWeight = 0.0;

        foreach ($mentions as $m) {
            $w = $m->position ? (1 / log($m->position + 1, 2)) : 0.5; // unranked prose mention
            $totalWeight += $w;

            if ($m->is_brand) {
                $brandWeight += $w;
            }
        }

        $pwSov = $totalWeight > 0 ? round(($brandWeight / $totalWeight) * 100, 2) : 0.0;

        // --- Citation share: owned-domain citations vs all ---
        $citations = DB::table('citations')->whereIn('run_id', $runIds)->get();
        $totalCitations = $citations->count();
        $ownedCitations = $citations->where('surface_bucket', 'owned')->count();
        $citationShare = $totalCitations > 0
            ? round(($ownedCitations / $totalCitations) * 100, 2)
            : 0.0;

        // --- Sentiment index: positive=100, neutral=50, negative=0 ---
        $brandSentiments = $mentions->where('is_brand', 1);
        $sentimentIndex = 50.0;

        if ($brandSentiments->count() > 0) {
            $sum = 0;
            foreach ($brandSentiments as $m) {
                $sum += match ($m->sentiment) {
                    'positive' => 100,
                    'negative' => 0,
                    default    => 50,
                };
            }
            $sentimentIndex = round($sum / $brandSentiments->count(), 2);
        }

        // --- Average position (median is more honest than mean) ---
        $positions = $mentions->where('is_brand', 1)->pluck('position')->filter()->sort()->values();
        $avgPosition = null;

        if ($positions->count() > 0) {
            $mid = (int) floor($positions->count() / 2);
            $avgPosition = $positions->count() % 2
                ? (float) $positions[$mid]
                : round(($positions[$mid - 1] + $positions[$mid]) / 2, 2);
        }

        $aiv = round(
            self::W_PRESENCE  * $presence +
            self::W_PW_SOV    * $pwSov +
            self::W_CITATION  * $citationShare +
            self::W_SENTIMENT * $sentimentIndex,
            2
        );

        MetricDaily::updateOrCreate(
            ['project_id' => $project->id, 'engine' => $engine, 'date' => $day],
            [
                'presence_rate'   => $presence,
                'sov'             => $sov,
                'pw_sov'          => $pwSov,
                'citation_share'  => $citationShare,
                'sentiment_index' => $sentimentIndex,
                'avg_position'    => $avgPosition,
                'aiv'             => $aiv,
                'total_runs'      => $totalRuns,
            ]
        );
    }

    /**
     * Competitor metrics reuse the SAME runs as the brand — never re-run
     * prompts per competitor. This single decision is what keeps gross margin
     * above 80%; a naive implementation multiplies COGS by the competitor count.
     */
    protected function rollupCompetitors(Project $project, string $day): void
    {
        $runIds = $project->runs()
            ->where('status', 'done')
            ->whereDate('run_at', $day)
            ->pluck('id');

        $totalRuns = $runIds->count();

        if ($totalRuns === 0) {
            return;
        }

        $mentions = DB::table('mentions')->whereIn('run_id', $runIds)->get();
        $allMentions = $mentions->count();

        foreach ($project->competitors as $competitor) {
            $names = array_map('mb_strtolower', $competitor->allAliases());

            $own = $mentions->filter(
                fn ($m) => in_array(mb_strtolower($m->entity_name), $names, true)
            );

            $presence = round(($own->pluck('run_id')->unique()->count() / $totalRuns) * 100, 2);
            $sov = $allMentions > 0 ? round(($own->count() / $allMentions) * 100, 2) : 0.0;

            $positions = $own->pluck('position')->filter()->sort()->values();
            $avgPosition = $positions->count() > 0
                ? round($positions->avg(), 2)
                : null;

            CompetitorMetricDaily::updateOrCreate(
                ['competitor_id' => $competitor->id, 'date' => $day],
                [
                    'project_id'    => $project->id,
                    'presence_rate' => $presence,
                    'sov'           => $sov,
                    'avg_position'  => $avgPosition,
                ]
            );
        }
    }
}
