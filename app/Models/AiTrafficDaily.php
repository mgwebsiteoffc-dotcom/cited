<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiTrafficDaily extends Model
{
    protected $table = 'ai_traffic_daily';

    protected $guarded = [];

    protected $casts = [
        'date'    => 'date',
        'revenue' => 'decimal:2',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function scopeAiOnly($q)
    {
        return $q->where('engine', '!=', 'non_ai');
    }
}
