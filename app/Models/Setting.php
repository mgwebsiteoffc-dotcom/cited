<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

/**
 * Database-backed configuration, editable by the super admin.
 *
 * Secrets (API keys, SMTP passwords) are encrypted at rest with the app key.
 * Everything is cached forever and busted on write, so reads cost nothing on
 * the hot path.
 */
class Setting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_encrypted' => 'boolean',
    ];

    public const CACHE_KEY = 'settings.all';

    /** All settings as a flat key => decrypted value map. */
    public static function all_cached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            $out = [];

            foreach (static::query()->get() as $row) {
                $out[$row->key] = $row->is_encrypted
                    ? static::safeDecrypt($row->value)
                    : $row->value;
            }

            return $out;
        });
    }

    public static function get(string $key, $default = null)
    {
        $all = static::all_cached();

        $value = $all[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $v = static::get($key);

        if ($v === null) {
            return $default;
        }

        return in_array(strtolower((string) $v), ['1', 'true', 'yes', 'on'], true);
    }

    public static function put(string $key, $value, string $group = 'general', bool $encrypt = false, string $type = 'text'): void
    {
        // An empty submit on a secret field means "leave it alone", not "erase it".
        if ($encrypt && ($value === null || $value === '')) {
            return;
        }

        static::updateOrCreate(
            ['key' => $key],
            [
                'value'        => $encrypt ? Crypt::encryptString((string) $value) : $value,
                'group'        => $group,
                'is_encrypted' => $encrypt,
                'type'         => $type,
            ]
        );

        static::flush();
    }

    public static function forget(string $key): void
    {
        static::where('key', $key)->delete();
        static::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Is a secret configured? Used to render "•••• set" without exposing it. */
    public static function isSet(string $key): bool
    {
        $v = static::get($key);

        return $v !== null && $v !== '';
    }

    protected static function safeDecrypt(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            // Usually means APP_KEY rotated after the value was written.
            Log::warning('Setting decrypt failed', ['error' => $e->getMessage()]);

            return null;
        }
    }
}
