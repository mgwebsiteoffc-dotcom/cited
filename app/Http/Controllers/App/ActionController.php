<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\ActionItem;
use App\Models\Project;
use App\Services\ActionGenerator;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        if (! $project->organization->plan?->action_center) {
            return view('app.actions.locked', compact('project'));
        }

        $status = $request->get('status', 'open');

        $actions = $project->actions()
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->orderByRaw("FIELD(impact,'high','medium','low')")
            ->orderByRaw("FIELD(effort,'low','medium','high')")
            ->get();

        $counts = [
            'open'        => $project->actions()->where('status', 'open')->count(),
            'in_progress' => $project->actions()->where('status', 'in_progress')->count(),
            'done'        => $project->actions()->where('status', 'done')->count(),
        ];

        return view('app.actions.index', compact('project', 'actions', 'status', 'counts'));
    }

    public function updateStatus(Request $request, Project $project, ActionItem $action)
    {
        $this->authorizeProject($project);
        abort_unless($action->project_id === $project->id, 403);

        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,done,dismissed'],
        ]);

        $action->update([
            'status'       => $data['status'],
            'completed_at' => $data['status'] === 'done' ? now() : null,
        ]);

        return back()->with('success', 'Action updated.');
    }

    public function regenerate(Project $project, ActionGenerator $generator)
    {
        $this->authorizeProject($project);

        $n = $generator->generate($project);

        return back()->with('success', "{$n} new action(s) generated.");
    }

    protected function authorizeProject(Project $project): void
    {
        abort_unless($project->organization_id === auth()->user()->organization_id, 403);
    }
}
