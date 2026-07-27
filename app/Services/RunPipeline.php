<?php

namespace App\Services;

use App\Models\Citation;
use App\Models\Mention;
use App\Models\Project;
use App\Models\Prompt;
use App\Models\Run;
use App\Services\Notifications\NotificationService;
use App\Services\Notifications\Recipients;
use Illuminate\Support\Facades\Log;

/**
 * Orchestrates: prompt -> engine -> raw answer -> mentions + citations -> metrics.
 */
class RunPipeline
{
    public function __construct(
        protected EngineManager $engines,
        protected MentionExtractor $extractor,
        protected CitationClassifier $classifier,
        protected ScoreCalculator $scores,
    ) {}

    /**
     * Execute a full sweep for a project across all active prompts and engines.
     *
     * @return array{runs:int, skipped:int, cost:float}
     */
    public function sweep(Project $project, ?array $engineKeys = null): array
    {
        $project->loadMissing('competitors', 'organization.plan');

        $org = $project->organization;
        $plan = $org?->plan;

        $engineKeys = $engineKeys ?: array_keys(config('geo.engines'));

        if ($plan) {
            $engineKeys = array_slice($engineKeys, 0, max(1, $plan->max_engines));
        }

        $samples = (int) config('geo.samples_per_prompt', 2);
        $prompts = $project->prompts()->where('is_active', true)->get();

        $made = 0;
        $skipped = 0;
        $cost = 0.0;

        foreach ($prompts as $prompt) {
            foreach ($engineKeys as $engineKey) {
                for ($s = 1; $s <= $samples; $s++) {
                    // Respect the plan's monthly run cap — this is the margin guard.
                    if ($org && $plan && $org->runs_used_this_month >= $plan->runs_per_month) {
                        $skipped++;
                        continue;
                    }

                    $run = $this->executeOne($project, $prompt, $engineKey, $s);

                    if ($run) {
                        $made++;
                        $cost += (float) $run->cost_usd;

                        if ($org) {
                            $org->increment('runs_used_this_month');
                        }
                    }
                }
            }
        }

        $previous = $project->metrics()
            ->where('engine', 'all')
            ->whereDate('date', '<', now()->toDateString())
            ->orderByDesc('date')
            ->first();

        $this->scores->rollup($project);

        app(ActionGenerator::class)->generate($project);

        $this->notify($project, $previous);

        return ['runs' => $made, 'skipped' => $skipped, 'cost' => round($cost, 4)];
    }

    /**
     * Notify the brand contact that a scan finished, and raise an alert if the
     * score fell sharply. Notification failures must never break a sweep.
     */
    protected function notify(Project $project, $previous): void
    {
        try {
            $latest = $project->metrics()->where('engine', 'all')->orderByDesc('date')->first();

            if (! $latest) {
                return;
            }

            $to = Recipients::forProject($project);

            if (Recipients::isEmpty($to)) {
                return;
            }

            $notifier = app(NotificationService::class);

            $payload = [
                'name'         => $to['name'],
                'brand_name'   => $project->brand_name,
                'aiv'          => number_format($latest->aiv, 1),
                'presence'     => number_format($latest->presence_rate, 0),
                'sov'          => number_format($latest->sov, 0),
                'owned_share'  => number_format($latest->citation_share, 1),
                'open_actions' => $project->actions()->whereIn('status', ['open', 'in_progress'])->count(),
                'report_url'   => config('app.url').'/projects/'.$project->id.'/report',
            ];

            // A meaningful drop is >15% relative, and only worth flagging once
            // there is a prior reading to compare against.
            if ($previous && $previous->aiv > 0) {
                $drop = (($previous->aiv - $latest->aiv) / $previous->aiv) * 100;

                if ($drop >= 15) {
                    $notifier->send('visibility_drop', $to, array_merge($payload, [
                        'previous_aiv' => number_format($previous->aiv, 1),
                        'drop'         => number_format($drop, 0),
                    ]), $project);

                    return;
                }
            }

            $notifier->send('report_ready', $to, $payload, $project);
        } catch (\Throwable $e) {
            Log::warning('Sweep notification failed', ['project' => $project->id, 'error' => $e->getMessage()]);
        }
    }

    public function executeOne(Project $project, Prompt $prompt, string $engineKey, int $sample = 1): ?Run
    {
        $run = Run::create([
            'project_id' => $project->id,
            'prompt_id'  => $prompt->id,
            'engine'     => $engineKey,
            'sample_no'  => $sample,
            'status'     => 'running',
            'run_at'     => now(),
        ]);

        try {
            $adapter = $this->engines->make($engineKey);

            $result = $adapter->run($prompt->text, [
                'project' => $project,
                'sample'  => $sample,
                'country' => $project->country,
                'city'    => $project->city,
            ]);

            $answer = (string) ($result['answer'] ?? '');

            $run->update([
                'status'       => 'done',
                'raw_response' => $answer,
                'cost_usd'     => $result['cost_usd'] ?? 0,
            ]);

            $this->storeMentions($run, $project, $answer);
            $this->storeCitations($run, $project, $result['citations'] ?? []);

            return $run;
        } catch (\Throwable $e) {
            Log::error('Run failed', ['engine' => $engineKey, 'error' => $e->getMessage()]);

            $run->update(['status' => 'failed', 'error' => $e->getMessage()]);

            return null;
        }
    }

    protected function storeMentions(Run $run, Project $project, string $answer): void
    {
        foreach ($this->extractor->extract($answer, $project) as $m) {
            Mention::create([
                'run_id'      => $run->id,
                'project_id'  => $project->id,
                'entity_name' => $m['entity_name'],
                'is_brand'    => $m['is_brand'],
                'position'    => $m['position'],
                'sentiment'   => $m['sentiment'],
                'rationale'   => $m['rationale'],
            ]);
        }
    }

    protected function storeCitations(Run $run, Project $project, array $citations): void
    {
        foreach ($citations as $c) {
            $url = $c['url'] ?? null;

            if (! $url) {
                continue;
            }

            $meta = $this->classifier->classify($url, $project->domain);

            Citation::create([
                'run_id'           => $run->id,
                'project_id'       => $project->id,
                'url'              => $url,
                'domain'           => $meta['domain'],
                'surface_bucket'   => $meta['surface_bucket'],
                'is_influenceable' => $meta['is_influenceable'],
                'anchor_context'   => $c['context'] ?? null,
            ]);
        }
    }
}
