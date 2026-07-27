<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AiLandingPage;
use App\Models\AiTrafficDaily;
use App\Models\Ga4Connection;
use App\Models\Project;
use App\Services\Analytics\AiSourceMap;
use App\Services\Analytics\Ga4Client;
use App\Services\Analytics\Ga4SyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $connection = $project->ga4Connection;
        $days = (int) $request->get('days', 30);

        if (! $connection) {
            return view('app.analytics.connect', compact('project'));
        }

        $since = now()->subDays($days)->toDateString();

        // ---- Totals ----
        $ai = AiTrafficDaily::where('project_id', $project->id)
            ->where('date', '>=', $since)
            ->aiOnly();

        $totals = (clone $ai)->selectRaw('
            COALESCE(SUM(sessions),0) sessions,
            COALESCE(SUM(conversions),0) conversions,
            COALESCE(SUM(revenue),0) revenue,
            COALESCE(SUM(engaged_sessions),0) engaged
        ')->first();

        $nonAi = AiTrafficDaily::where('project_id', $project->id)
            ->where('date', '>=', $since)
            ->where('engine', 'non_ai')
            ->selectRaw('COALESCE(SUM(sessions),0) sessions, COALESCE(SUM(conversions),0) conversions, COALESCE(SUM(revenue),0) revenue')
            ->first();

        $totalSessions = $totals->sessions + $nonAi->sessions;
        $aiShare = $totalSessions > 0 ? round($totals->sessions / $totalSessions * 100, 2) : 0;

        $aiCvr    = $totals->sessions > 0 ? round($totals->conversions / $totals->sessions * 100, 2) : 0;
        $nonAiCvr = $nonAi->sessions > 0 ? round($nonAi->conversions / $nonAi->sessions * 100, 2) : 0;
        $cvrLift  = $nonAiCvr > 0 ? round((($aiCvr - $nonAiCvr) / $nonAiCvr) * 100, 1) : 0;

        // ---- By engine ----
        $byEngine = (clone $ai)
            ->select('engine',
                DB::raw('SUM(sessions) sessions'),
                DB::raw('SUM(conversions) conversions'),
                DB::raw('SUM(revenue) revenue'))
            ->groupBy('engine')
            ->orderByDesc('sessions')
            ->get();

        // ---- Daily trend ----
        $trend = (clone $ai)
            ->select('date',
                DB::raw('SUM(sessions) sessions'),
                DB::raw('SUM(revenue) revenue'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // ---- Landing pages ----
        $landingPages = AiLandingPage::where('project_id', $project->id)
            ->where('date', '>=', $since)
            ->select('path',
                DB::raw('SUM(sessions) sessions'),
                DB::raw('SUM(conversions) conversions'),
                DB::raw('SUM(revenue) revenue'))
            ->groupBy('path')
            ->orderByDesc('sessions')
            ->limit(12)
            ->get();

        // ---- THE LOOP: visibility vs revenue, week over week ----
        $correlation = $this->correlate($project, $days);

        return view('app.analytics.index', compact(
            'project', 'connection', 'days', 'totals', 'nonAi', 'aiShare',
            'aiCvr', 'nonAiCvr', 'cvrLift', 'byEngine', 'trend',
            'landingPages', 'correlation'
        ));
    }

    /**
     * Pairs weekly AI Visibility Score against weekly AI-sourced revenue.
     *
     * This is the answer to "we improved the score, so what?" — the question
     * that ends most AI-visibility subscriptions around month four.
     */
    protected function correlate(Project $project, int $days): array
    {
        $since = now()->subDays($days)->toDateString();

        $visibility = $project->metrics()
            ->where('engine', 'all')
            ->where('date', '>=', $since)
            ->orderBy('date')
            ->get(['date', 'aiv']);

        $traffic = AiTrafficDaily::where('project_id', $project->id)
            ->where('date', '>=', $since)
            ->aiOnly()
            ->select('date', DB::raw('SUM(sessions) sessions'), DB::raw('SUM(revenue) revenue'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        if ($visibility->isEmpty() || $traffic->isEmpty()) {
            return ['weeks' => [], 'r' => null, 'strength' => null];
        }

        // Bucket both series by ISO week.
        $vWeeks = [];
        foreach ($visibility as $v) {
            $vWeeks[$v->date->format('o-W')][] = (float) $v->aiv;
        }

        $tWeeks = [];
        foreach ($traffic as $t) {
            $key = \Illuminate\Support\Carbon::parse($t->date)->format('o-W');
            $tWeeks[$key]['sessions'] = ($tWeeks[$key]['sessions'] ?? 0) + $t->sessions;
            $tWeeks[$key]['revenue']  = ($tWeeks[$key]['revenue'] ?? 0) + (float) $t->revenue;
            $tWeeks[$key]['days']     = ($tWeeks[$key]['days'] ?? 0) + 1;
        }

        $weeks = [];
        foreach ($vWeeks as $week => $aivs) {
            if (! isset($tWeeks[$week])) {
                continue;
            }

            // Skip partial weeks. A week with two days of data pairs a full
            // visibility score against a fraction of the revenue, which drags
            // the coefficient toward nonsense — the most common way this kind
            // of correlation gets reported wrong.
            if ($tWeeks[$week]['days'] < 5) {
                continue;
            }

            $weeks[] = [
                'week'     => $week,
                'aiv'      => round(array_sum($aivs) / count($aivs), 2),
                'sessions' => $tWeeks[$week]['sessions'],
                'revenue'  => round($tWeeks[$week]['revenue'], 2),
            ];
        }

        return [
            'weeks'    => $weeks,
            'r'        => $r = $this->pearson(array_column($weeks, 'aiv'), array_column($weeks, 'revenue')),
            'strength' => $this->strength($r),
        ];
    }

    protected function pearson(array $x, array $y): ?float
    {
        $n = count($x);

        // Below four paired points a correlation coefficient is noise, not signal.
        if ($n < 4) {
            return null;
        }

        $mx = array_sum($x) / $n;
        $my = array_sum($y) / $n;

        $num = 0.0;
        $dx = 0.0;
        $dy = 0.0;

        for ($i = 0; $i < $n; $i++) {
            $a = $x[$i] - $mx;
            $b = $y[$i] - $my;
            $num += $a * $b;
            $dx  += $a * $a;
            $dy  += $b * $b;
        }

        if ($dx == 0.0 || $dy == 0.0) {
            return null;
        }

        return round($num / sqrt($dx * $dy), 3);
    }

    protected function strength(?float $r): ?string
    {
        if ($r === null) {
            return null;
        }

        $a = abs($r);

        return match (true) {
            $a >= 0.7 => 'strong',
            $a >= 0.4 => 'moderate',
            $a >= 0.2 => 'weak',
            default   => 'negligible',
        };
    }

    // ---------------- Connection management ----------------

    public function store(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $data = $request->validate([
            'property_id'          => ['required', 'string', 'max:32'],
            'service_account_json' => ['nullable', 'string'],
            'currency'             => ['nullable', 'string', 'max:8'],
        ]);

        // Validate credentials before saving so failures surface immediately.
        if (! empty($data['service_account_json'])) {
            try {
                Ga4Client::fromJson($data['service_account_json'])->verify($data['property_id']);
            } catch (\Throwable $e) {
                return back()->with('error', 'GA4 connection failed: '.$e->getMessage());
            }
        }

        Ga4Connection::updateOrCreate(
            ['project_id' => $project->id],
            [
                'property_id'          => $data['property_id'],
                'service_account_json' => $data['service_account_json'] ?: null,
                'currency'             => $data['currency'] ?? 'INR',
                'is_active'            => true,
            ]
        );

        return redirect()->route('analytics.index', $project)
            ->with('success', 'GA4 connected. Run a sync to pull your AI referral traffic.');
    }

    public function sync(Project $project, Ga4SyncService $service)
    {
        $this->authorizeProject($project);

        try {
            $r = $service->sync($project);
        } catch (\Throwable $e) {
            return back()->with('error', 'Sync failed: '.$e->getMessage());
        }

        return back()->with('success', sprintf(
            'Synced %s AI sessions, %s conversions, ₹%s revenue.',
            number_format($r['sessions']),
            number_format($r['conversions']),
            number_format($r['revenue'])
        ));
    }

    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->ga4Connection?->delete();

        return redirect()->route('analytics.index', $project)->with('success', 'GA4 disconnected.');
    }

    protected function authorizeProject(Project $project): void
    {
        abort_unless($project->organization_id === auth()->user()->organization_id, 403);
    }
}
