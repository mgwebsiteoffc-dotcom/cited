<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /** Printable, white-labelable client report. */
    public function show(Project $project)
    {
        abort_unless($project->organization_id === auth()->user()->organization_id, 403);

        $org = $project->organization;
        $latest = $project->metrics()->where('engine', 'all')->orderByDesc('date')->first();

        $buckets = $project->citations()
            ->select('surface_bucket', DB::raw('count(*) as n'))
            ->groupBy('surface_bucket')->orderByDesc('n')->get();

        $topDomains = $project->citations()
            ->select('domain', 'surface_bucket', DB::raw('count(*) as n'))
            ->groupBy('domain', 'surface_bucket')->orderByDesc('n')->limit(14)->get();

        $competitors = DB::table('competitor_metrics_daily')
            ->join('competitors', 'competitors.id', '=', 'competitor_metrics_daily.competitor_id')
            ->where('competitor_metrics_daily.project_id', $project->id)
            ->whereIn('competitor_metrics_daily.date', function ($q) use ($project) {
                $q->select(DB::raw('MAX(date)'))->from('competitor_metrics_daily')
                  ->where('project_id', $project->id);
            })
            ->select('competitors.name', 'competitor_metrics_daily.sov', 'competitor_metrics_daily.presence_rate')
            ->orderByDesc('competitor_metrics_daily.sov')->get();

        $actions = $project->actions()->whereIn('status', ['open', 'in_progress'])
            ->orderByRaw("FIELD(impact,'high','medium','low')")->limit(8)->get();

        $totalCitations = $project->citations()->count();

        // AI revenue attribution, when GA4 is connected.
        $aiTraffic = null;
        if ($project->ga4Connection) {
            $aiTraffic = \App\Models\AiTrafficDaily::where('project_id', $project->id)
                ->where('date', '>=', now()->subDays(30)->toDateString())
                ->aiOnly()
                ->selectRaw('COALESCE(SUM(sessions),0) sessions, COALESCE(SUM(conversions),0) conversions, COALESCE(SUM(revenue),0) revenue')
                ->first();
        }

        return view('app.reports.show', compact(
            'project', 'org', 'latest', 'buckets', 'topDomains',
            'competitors', 'actions', 'totalCitations', 'aiTraffic'
        ));
    }
}
