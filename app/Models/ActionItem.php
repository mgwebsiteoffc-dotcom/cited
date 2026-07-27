<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActionItem extends Model
{
    protected $table = 'actions';

    protected $guarded = [];

    protected $casts = [
        'linked_prompt_ids' => 'array',
        'completed_at'      => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function impactColor(): string
    {
        return match ($this->impact) {
            'high'   => 'bg-rose-100 text-rose-700',
            'medium' => 'bg-amber-100 text-amber-700',
            default  => 'bg-slate-100 text-slate-600',
        };
    }
}
