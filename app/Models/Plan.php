<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'white_label'   => 'boolean',
        'action_center' => 'boolean',
        'api_access'    => 'boolean',
        'is_agency'     => 'boolean',
        'is_active'     => 'boolean',
        'is_featured'   => 'boolean',
    ];

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class);
    }

    public function getPriceLabelAttribute(): string
    {
        return $this->price_inr === 0 ? 'Free' : '₹'.number_format($this->price_inr);
    }

    public function cadenceLabel(): string
    {
        return match ($this->cadence) {
            'daily'        => 'Daily',
            'twice_weekly' => '2×/week',
            default        => 'Weekly',
        };
    }
}
