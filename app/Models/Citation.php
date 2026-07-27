<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Citation extends Model
{
    protected $guarded = [];

    protected $casts = ['is_influenceable' => 'boolean'];

    public function run(): BelongsTo
    {
        return $this->belongsTo(Run::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public static function buckets(): array
    {
        return [
            'owned'       => 'Owned',
            'marketplace' => 'Marketplace',
            'community'   => 'Community',
            'video'       => 'Video',
            'review'      => 'Review',
            'editorial'   => 'Editorial',
            'directory'   => 'Directory',
            'other'       => 'Other',
        ];
    }

    public static function bucketColor(string $bucket): string
    {
        return match ($bucket) {
            'owned'       => '#10b981',
            'marketplace' => '#f59e0b',
            'community'   => '#ef4444',
            'video'       => '#8b5cf6',
            'review'      => '#3b82f6',
            'editorial'   => '#ec4899',
            'directory'   => '#14b8a6',
            default       => '#94a3b8',
        };
    }
}
