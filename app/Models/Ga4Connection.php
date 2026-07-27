<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ga4Connection extends Model
{
    protected $table = 'ga4_connections';

    protected $guarded = [];

    protected $casts = [
        'is_active'             => 'boolean',
        'last_synced_at'        => 'datetime',
        // Credentials never sit in plaintext in the DB.
        'service_account_json'  => 'encrypted',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function credentials(): ?array
    {
        if (! $this->service_account_json) {
            return null;
        }

        $decoded = json_decode($this->service_account_json, true);

        return is_array($decoded) ? $decoded : null;
    }
}
