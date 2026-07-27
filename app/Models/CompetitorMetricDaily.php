<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetitorMetricDaily extends Model
{
    protected $table = 'competitor_metrics_daily';

    protected $guarded = [];

    protected $casts = ['date' => 'date'];

    public function competitor(): BelongsTo
    {
        return $this->belongsTo(Competitor::class);
    }
}
