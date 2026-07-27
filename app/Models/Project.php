<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    protected $guarded = [];

    protected $attributes = [
        'notifications_enabled' => true,
    ];

    protected $casts = [
        'aliases'     => 'array',
        'is_active'   => 'boolean',
        'notifications_enabled' => 'boolean',
        'last_run_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function prompts(): HasMany
    {
        return $this->hasMany(Prompt::class);
    }

    public function competitors(): HasMany
    {
        return $this->hasMany(Competitor::class);
    }

    public function runs(): HasMany
    {
        return $this->hasMany(Run::class);
    }

    public function citations(): HasMany
    {
        return $this->hasMany(Citation::class);
    }

    public function mentions(): HasMany
    {
        return $this->hasMany(Mention::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(ActionItem::class);
    }

    public function metrics(): HasMany
    {
        return $this->hasMany(MetricDaily::class);
    }

    public function ga4Connection(): HasOne
    {
        return $this->hasOne(Ga4Connection::class);
    }

    public function aiTraffic(): HasMany
    {
        return $this->hasMany(AiTrafficDaily::class);
    }

    /** All names that count as "this brand" in an answer. */
    public function allAliases(): array
    {
        return array_values(array_filter(array_merge([$this->brand_name], $this->aliases ?? [])));
    }

    public function latestMetric(): ?MetricDaily
    {
        return $this->metrics()->where('engine', 'all')->orderByDesc('date')->first();
    }
}
