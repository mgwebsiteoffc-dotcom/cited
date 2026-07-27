<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $org = auth()->user()->organization;

        $projects = $org->projects()->where('is_active', true)->latest()->get();

        $project = $projects->first();

        if (! $project) {
            return view('app.dashboard-empty', compact('org'));
        }

        return redirect()->route('projects.show', $project);
    }

    public function show(Project $project)
    {
        $this->authorizeProject($project);

        $project->load('competitors');

        $latest = $project->metrics()->where('engine', 'all')->orderByDesc('date')->first();

        $trend = $project->metrics()
            ->where('engine', 'all')
            ->orderBy('date')
            ->limit(60)
            ->get(['date', 'aiv', 'presence_rate', 'sov']);

        $byEngine = $project->metrics()
            ->where('engine', '!=', 'all')
            ->whereIn('date', function ($q) use ($project) {
                $q->select(DB::raw('MAX(date)'))
                  ->from('metrics_daily')
                  ->where('project_id', $project->id);
            })
            ->get();

        $totalCitations = $project->citations()->count();

        $buckets = $project->citations()
            ->select('surface_bucket', DB::raw('count(*) as n'))
            ->groupBy('surface_bucket')
            ->orderByDesc('n')
            ->get();

        $topDomains = $project->citations()
            ->select('domain', 'surface_bucket', 'is_influenceable', DB::raw('count(*) as n'))
            ->groupBy('domain', 'surface_bucket', 'is_influenceable')
            ->orderByDesc('n')
            ->limit(12)
            ->get();

        $competitorMetrics = DB::table('competitor_metrics_daily')
            ->join('competitors', 'competitors.id', '=', 'competitor_metrics_daily.competitor_id')
            ->where('competitor_metrics_daily.project_id', $project->id)
            ->whereIn('competitor_metrics_daily.date', function ($q) use ($project) {
                $q->select(DB::raw('MAX(date)'))
                  ->from('competitor_metrics_daily')
                  ->where('project_id', $project->id);
            })
            ->select('competitors.name', 'competitor_metrics_daily.presence_rate',
                     'competitor_metrics_daily.sov', 'competitor_metrics_daily.avg_position')
            ->orderByDesc('competitor_metrics_daily.sov')
            ->get();

        $openActions = $project->actions()
            ->whereIn('status', ['open', 'in_progress'])
            ->orderByRaw("FIELD(impact,'high','medium','low')")
            ->limit(5)
            ->get();

        $projects = auth()->user()->organization->projects()->where('is_active', true)->get();

        $ownedShare = $latest?->citation_share ?? 0;

        return view('app.project-dashboard', compact(
            'project', 'projects', 'latest', 'trend', 'byEngine', 'buckets',
            'topDomains', 'competitorMetrics', 'openActions', 'totalCitations', 'ownedShare'
        ));
    }

    protected function authorizeProject(Project $project): void
    {
        abort_unless($project->organization_id === auth()->user()->organization_id, 403);
    }
}
