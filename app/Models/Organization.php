<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $guarded = [];

    protected $attributes = [
        'notifications_enabled' => true,
    ];

    protected $casts = [
        'is_agency'          => 'boolean',
        'notifications_enabled' => 'boolean',
        'trial_ends_at'      => 'datetime',
        'plan_expires_at'    => 'datetime',
        'usage_period_start' => 'date',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function onTrial(): bool
    {
        return $this->plan_status === 'trialing'
            && $this->trial_ends_at
            && $this->trial_ends_at->isFuture();
    }

    public function isActive(): bool
    {
        return $this->plan_status === 'active' || $this->onTrial();
    }

    /** Remaining runs in the current billing period. */
    public function runsRemaining(): int
    {
        $cap = $this->plan?->runs_per_month ?? 0;

        return max(0, $cap - $this->runs_used_this_month);
    }

    public function displayBrand(): string
    {
        return $this->brand_name ?: config('app.name');
    }

    public function displayColor(): string
    {
        return $this->brand_color ?: '#4f46e5';
    }

    /** White-label only unlocks if the plan allows it. */
    public function whiteLabelEnabled(): bool
    {
        return (bool) ($this->plan?->white_label);
    }
}
