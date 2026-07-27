<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CitationController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $bucket = $request->get('bucket');

        $query = $project->citations()
            ->select('url', 'domain', 'surface_bucket', 'is_influenceable', DB::raw('count(*) as n'))
            ->groupBy('url', 'domain', 'surface_bucket', 'is_influenceable')
            ->orderByDesc('n');

        if ($bucket) {
            $query->where('surface_bucket', $bucket);
        }

        $citations = $query->paginate(30)->withQueryString();

        $total = $project->citations()->count();

        $buckets = $project->citations()
            ->select('surface_bucket', DB::raw('count(*) as n'))
            ->groupBy('surface_bucket')
            ->orderByDesc('n')
            ->get();

        return view('app.citations.index', compact('project', 'citations', 'buckets', 'total', 'bucket'));
    }

    protected function authorizeProject(Project $project): void
    {
        abort_unless($project->organization_id === auth()->user()->organization_id, 403);
    }
}
