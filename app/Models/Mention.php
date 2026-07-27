<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mention extends Model
{
    protected $guarded = [];

    protected $casts = ['is_brand' => 'boolean'];

    public function run(): BelongsTo
    {
        return $this->belongsTo(Run::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
