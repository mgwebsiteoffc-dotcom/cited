<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $guarded = [];

    protected $casts = [
        'variables'        => 'array',
        'email_enabled'    => 'boolean',
        'whatsapp_enabled' => 'boolean',
        'is_system'        => 'boolean',
    ];

    public function logs()
    {
        return $this->hasMany(NotificationLog::class, 'template_key', 'key');
    }

    public function channelLabel(): string
    {
        return match ($this->channel) {
            'email'    => 'Email only',
            'whatsapp' => 'WhatsApp only',
            default    => 'Email + WhatsApp',
        };
    }
}
