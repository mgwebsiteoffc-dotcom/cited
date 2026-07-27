<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiLandingPage extends Model
{
    protected $table = 'ai_landing_pages';

    protected $guarded = [];

    protected $casts = [
        'date'    => 'date',
        'revenue' => 'decimal:2',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
