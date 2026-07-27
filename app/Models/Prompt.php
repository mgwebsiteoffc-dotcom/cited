<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prompt extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function runs(): HasMany
    {
        return $this->hasMany(Run::class);
    }

    public static function clusters(): array
    {
        return [
            'discovery'   => 'Discovery',
            'comparison'  => 'Comparison',
            'use_case'    => 'Use case',
            'price_value' => 'Price / value',
            'trust'       => 'Trust / objection',
        ];
    }
}
