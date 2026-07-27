<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $guarded = [];

    protected $casts = ['sent_at' => 'datetime'];

    public function notifiable()
    {
        return $this->morphTo();
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'sent'      => 'bg-emerald-100 text-emerald-700',
            'simulated' => 'bg-amber-100 text-amber-700',
            'failed'    => 'bg-rose-100 text-rose-700',
            default     => 'bg-slate-100 text-slate-600',
        };
    }
}
