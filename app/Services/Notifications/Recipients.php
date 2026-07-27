<?php

namespace App\Services\Notifications;

use App\Models\Organization;
use App\Models\Project;
use App\Models\User;

/**
 * Works out who a notification should actually reach.
 *
 * Priority is deliberate: the brand's own contact details win, because an
 * agency managing ten clients wants the client to hear about their brand — not
 * the agency inbox. We fall back to the workspace owner so a message is never
 * silently dropped just because a brand contact was left blank.
 */
class Recipients
{
    /** @return array{email:?string, phone:?string, name:?string} */
    public static function forProject(Project $project): array
    {
        if (! $project->notifications_enabled) {
            return ['email' => null, 'phone' => null, 'name' => null];
        }

        $org = $project->organization;

        // Brand-level contact first.
        if ($project->contact_email || $project->contact_phone) {
            return [
                'email' => $project->contact_email,
                'phone' => $project->contact_phone,
                'name'  => $project->contact_name ?: $project->brand_name,
            ];
        }

        return self::forOrganization($org, $project->brand_name);
    }

    /** @return array{email:?string, phone:?string, name:?string} */
    public static function forOrganization(?Organization $org, ?string $fallbackName = null): array
    {
        if (! $org || ! $org->notifications_enabled) {
            return ['email' => null, 'phone' => null, 'name' => null];
        }

        $owner = $org->users()->where('role', 'owner')->first()
            ?: $org->users()->first();

        return [
            'email' => $owner?->email,
            'phone' => $org->contact_phone ?: $owner?->phone,
            'name'  => $owner?->name ?: ($fallbackName ?: $org->name),
        ];
    }

    /** @return array{email:?string, phone:?string, name:?string} */
    public static function forUser(User $user): array
    {
        return [
            'email' => $user->email,
            'phone' => $user->phone ?: $user->organization?->contact_phone,
            'name'  => $user->name,
        ];
    }

    public static function isEmpty(array $to): bool
    {
        return empty($to['email']) && empty($to['phone']);
    }
}
