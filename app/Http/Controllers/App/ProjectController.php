<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\CorpusPrompt;
use App\Models\Project;
use App\Services\RunPipeline;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->organization->projects()->latest()->get();

        return view('app.projects.index', compact('projects'));
    }

    public function create()
    {
        $org = auth()->user()->organization;
        $verticals = CorpusPrompt::distinct()->pluck('vertical');

        return view('app.projects.create', compact('org', 'verticals'));
    }

    public function store(Request $request)
    {
        $org = auth()->user()->organization;
        $plan = $org->plan;

        if ($plan && $org->projects()->count() >= $plan->max_projects) {
            return back()->with('error', "Your {$plan->name} plan allows {$plan->max_projects} brand(s). Upgrade to add more.");
        }

        $data = $request->validate([
            'brand_name'    => ['required', 'string', 'max:150'],
            'domain'        => ['required', 'string', 'max:190'],
            'category'      => ['nullable', 'string', 'max:120'],
            'city'          => ['nullable', 'string', 'max:120'],
            'aliases'       => ['nullable', 'string'],
            'competitors'   => ['nullable', 'string'],
            'vertical'      => ['nullable', 'string'],
            'contact_name'  => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $domain = preg_replace('#^https?://#', '', trim($data['domain']));
        $domain = preg_replace('#^www\.#', '', rtrim($domain, '/'));

        $project = $org->projects()->create([
            'brand_name' => $data['brand_name'],
            'domain'     => $domain,
            'category'   => $data['category'] ?? null,
            'city'       => $data['city'] ?? null,
            'country'    => 'IN',
            'aliases'    => $this->splitList($data['aliases'] ?? ''),
            'contact_name'  => $data['contact_name'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? null,
        ]);

        // Competitors
        $maxComp = $plan?->max_competitors ?? 3;
        foreach (array_slice($this->splitList($data['competitors'] ?? ''), 0, $maxComp) as $name) {
            $project->competitors()->create(['name' => $name]);
        }

        // Seed prompts from the India corpus so onboarding finishes in minutes,
        // not hours. Setup friction is the #1 reason trials never activate.
        $this->seedPrompts($project, $data['vertical'] ?? null, $plan?->max_prompts ?? 25);

        return redirect()->route('prompts.index', $project)
            ->with('success', 'Brand added with a starter prompt set. Review them, then run your first sweep.');
    }

    public function edit(Project $project)
    {
        $this->authorizeProject($project);

        return view('app.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeProject($project);

        $data = $request->validate([
            'brand_name' => ['required', 'string', 'max:150'],
            'domain'     => ['required', 'string', 'max:190'],
            'category'   => ['nullable', 'string', 'max:120'],
            'city'       => ['nullable', 'string', 'max:120'],
            'aliases'    => ['nullable', 'string'],
            'contact_name'  => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $project->update([
            'brand_name' => $data['brand_name'],
            'domain'     => preg_replace('#^https?://(www\.)?#', '', rtrim(trim($data['domain']), '/')),
            'category'   => $data['category'] ?? null,
            'city'       => $data['city'] ?? null,
            'aliases'    => $this->splitList($data['aliases'] ?? ''),
            'contact_name'  => $data['contact_name'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? null,
            'notifications_enabled' => $request->boolean('notifications_enabled'),
        ]);

        return back()->with('success', 'Brand updated.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeProject($project);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Brand removed.');
    }

    /** Fire a sweep on demand. */
    public function run(Project $project, RunPipeline $pipeline)
    {
        $this->authorizeProject($project);

        $org = $project->organization;

        if (! $org->isActive()) {
            return back()->with('error', 'Your plan is not active.');
        }

        if ($org->runsRemaining() <= 0) {
            return back()->with('error', 'You have used all runs in this billing period. Upgrade for more.');
        }

        $result = $pipeline->sweep($project);

        $msg = "Sweep complete: {$result['runs']} runs executed.";

        if ($result['skipped'] > 0) {
            $msg .= " {$result['skipped']} skipped (plan run cap reached).";
        }

        return back()->with('success', $msg);
    }

    protected function seedPrompts(Project $project, ?string $vertical, int $max): void
    {
        $query = CorpusPrompt::query();

        if ($vertical) {
            $query->where('vertical', $vertical);
        }

        $corpus = $query->inRandomOrder()->limit($max)->get();

        $brand = $project->brand_name;
        $category = $project->category ?: 'product';
        $city = $project->city;

        foreach ($corpus as $c) {
            $text = str_replace(
                ['{brand}', '{category}', '{city}'],
                [$brand, $category, $city ?: 'India'],
                $c->text
            );

            $project->prompts()->create([
                'text'     => $text,
                'cluster'  => $c->cluster,
                'language' => $c->language,
                'source'   => 'corpus',
            ]);
        }

        // Fallback if the corpus is empty for that vertical.
        if ($project->prompts()->count() === 0) {
            foreach ([
                ["best {$category} in India", 'discovery'],
                ["top {$category} brands 2026", 'discovery'],
                ["{$brand} review", 'trust'],
                ["best affordable {$category} under 1000", 'price_value'],
                ["{$brand} vs alternatives", 'comparison'],
            ] as [$t, $cluster]) {
                $project->prompts()->create([
                    'text' => $t, 'cluster' => $cluster, 'source' => 'auto',
                ]);
            }
        }
    }

    protected function splitList(string $raw): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[\n,]+/', $raw) ?: [])));
    }

    protected function authorizeProject(Project $project): void
    {
        abort_unless($project->organization_id === auth()->user()->organization_id, 403);
    }
}
