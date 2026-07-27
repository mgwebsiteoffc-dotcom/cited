<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Competitor extends Model
{
    protected $guarded = [];

    protected $casts = ['aliases' => 'array'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function allAliases(): array
    {
        return array_values(array_filter(array_merge([$this->name], $this->aliases ?? [])));
    }
}
