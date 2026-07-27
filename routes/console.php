<?php

use App\Models\Project;
use App\Models\Organization;
use App\Services\Analytics\Ga4SyncService;
use App\Services\Notifications\NotificationService;
use App\Services\Notifications\Recipients;
use App\Services\RunPipeline;
use Illuminate\Support\Facades\Schedule;

/*
| Scheduled sweeps honour each plan's cadence. Weekly on entry tiers is a
| deliberate margin decision: daily runs multiply COGS by 7 and buyers cannot
| act on daily noise anyway. Daily is sold as a premium upgrade.
*/

Schedule::call(function () {
    Project::with('organization.plan')
        ->where('is_active', true)
        ->chunk(50, function ($projects) {
            foreach ($projects as $project) {
                $cadence = $project->organization?->plan?->cadence ?? 'weekly';

                $due = match ($cadence) {
                    'daily'        => true,
                    'twice_weekly' => in_array(now()->dayOfWeek, [1, 4]),
                    default        => now()->dayOfWeek === 1,
                };

                if ($due && $project->organization?->isActive()) {
                    app(RunPipeline::class)->sweep($project);
                }
            }
        });
})->dailyAt('03:00')->name('geo-sweep')->withoutOverlapping();

/*
| Nightly GA4 pull so the visibility↔revenue correlation stays current.
| Failures are logged per-project and never abort the batch.
*/
Schedule::call(function () {
    Project::with('ga4Connection')
        ->where('is_active', true)
        ->whereHas('ga4Connection', fn ($q) => $q->where('is_active', true))
        ->chunk(50, function ($projects) {
            foreach ($projects as $project) {
                try {
                    app(Ga4SyncService::class)->sync($project, 30);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('GA4 nightly sync failed', [
                        'project' => $project->id,
                        'error'   => $e->getMessage(),
                    ]);
                }
            }
        });
})->dailyAt('04:00')->name('ga4-sync')->withoutOverlapping();

/*
| Trial-ending nudge, 3 days out. Runs once daily and only for workspaces
| still on trial, so nobody gets chased after they've already paid.
*/
Schedule::call(function () {
    Organization::with('users', 'projects')
        ->where('plan_status', 'trialing')
        ->whereNotNull('trial_ends_at')
        ->whereBetween('trial_ends_at', [now()->addDays(2), now()->addDays(3)])
        ->chunk(50, function ($orgs) {
            foreach ($orgs as $org) {
                $to = Recipients::forOrganization($org);

                if (Recipients::isEmpty($to)) {
                    continue;
                }

                app(NotificationService::class)->send('trial_ending', $to, [
                    'name'        => $to['name'],
                    'days_left'   => (int) ceil(now()->diffInDays($org->trial_ends_at, false)),
                    'trial_ends'  => $org->trial_ends_at->format('d M Y'),
                    'prompts'     => \App\Models\Prompt::whereIn('project_id', $org->projects->pluck('id'))->count(),
                    'citations'   => \App\Models\Citation::whereIn('project_id', $org->projects->pluck('id'))->count(),
                    'billing_url' => config('app.url').'/billing',
                ], $org);
            }
        });
})->dailyAt('10:00')->name('trial-ending')->withoutOverlapping();
