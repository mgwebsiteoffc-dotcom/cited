<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Prompt;
use Illuminate\Http\Request;

class PromptController extends Controller
{
    public function index(Project $project)
    {
        $this->authorizeProject($project);

        $prompts = $project->prompts()->orderBy('cluster')->get();
        $plan = $project->organization->plan;

        return view('app.prompts.index', compact('project', 'prompts', 'plan'));
    }

    public function store(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $plan = $project->organization->plan;

        if ($plan && $project->prompts()->count() >= $plan->max_prompts) {
            return back()->with('error', "Your plan allows {$plan->max_prompts} prompts. Upgrade to track more.");
        }

        $data = $request->validate([
            'text'    => ['required', 'string', 'max:500'],
            'cluster' => ['required', 'in:discovery,comparison,use_case,price_value,trust'],
        ]);

        $project->prompts()->create($data + ['source' => 'manual']);

        return back()->with('success', 'Prompt added.');
    }

    public function toggle(Project $project, Prompt $prompt)
    {
        $this->authorizeProject($project);
        abort_unless($prompt->project_id === $project->id, 403);

        $prompt->update(['is_active' => ! $prompt->is_active]);

        return back();
    }

    public function destroy(Project $project, Prompt $prompt)
    {
        $this->authorizeProject($project);
        abort_unless($prompt->project_id === $project->id, 403);

        $prompt->delete();

        return back()->with('success', 'Prompt removed.');
    }

    protected function authorizeProject(Project $project): void
    {
        abort_unless($project->organization_id === auth()->user()->organization_id, 403);
    }
}
