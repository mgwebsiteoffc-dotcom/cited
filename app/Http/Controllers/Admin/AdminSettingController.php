<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use App\Models\Setting;
use App\Services\Notifications\NotificationService;
use App\Services\Notifications\WhatsAppService;
use App\Support\SettingsRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class AdminSettingController extends Controller
{
    public function index(Request $request, NotificationService $notifier)
    {
        $group = $request->get('group', 'general');
        $groups = SettingsRegistry::groups();

        abort_unless(isset($groups[$group]), 404);

        return view('admin.settings.index', [
            'groups'           => $groups,
            'activeGroup'      => $group,
            'fields'           => $groups[$group]['fields'],
            'values'           => Setting::all_cached(),
            'isLive'           => $notifier->isLive(),
            'simulationReason' => $notifier->simulationReason(),
            'environment'      => app()->environment(),
        ]);
    }

    public function update(Request $request)
    {
        $group = $request->get('group', 'general');
        $groups = SettingsRegistry::groups();

        abort_unless(isset($groups[$group]), 404);

        foreach ($groups[$group]['fields'] as $key => $def) {
            if (! $request->has($key)) {
                continue;
            }

            $value = $request->input($key);
            $secret = (bool) ($def['secret'] ?? false);

            // Blank secret means "keep existing value", never "wipe it".
            if ($secret && ($value === null || $value === '')) {
                continue;
            }

            Setting::put($key, $value, $group, $secret, $def['type'] ?? 'text');
        }

        Setting::flush();

        return back()->with('success', $groups[$group]['label'].' settings saved.');
    }

    public function clearSecret(Request $request)
    {
        $key = $request->validate(['key' => ['required', 'string']])['key'];

        abort_unless(SettingsRegistry::isSecret($key), 403, 'Only secret fields can be cleared this way.');

        Setting::forget($key);

        return back()->with('success', 'Credential cleared.');
    }

    public function testEmail(Request $request, NotificationService $notifier)
    {
        $to = $request->input('email') ?: Setting::get('notify_test_recipient');

        if (! $to) {
            return back()->with('error', 'Set a test recipient email first.');
        }

        $template = NotificationTemplate::where('key', 'test')->first();

        if (! $template) {
            return back()->with('error', 'The "test" template is missing. Re-run the seeder.');
        }

        $log = $notifier->sendEmail($template, ['email' => $to, 'name' => 'Admin'], [
            'environment' => app()->environment(),
        ]);

        if (! $log) {
            return back()->with('error', 'Email channel is disabled in Notification delivery settings.');
        }

        return back()->with(
            $log->status === 'failed' ? 'error' : 'success',
            match ($log->status) {
                'sent'      => "Test email delivered to {$to}.",
                'simulated' => "Simulated only, nothing was sent. {$log->error}",
                default     => "Failed: {$log->error}",
            }
        );
    }

    public function testWhatsApp(Request $request, NotificationService $notifier)
    {
        $to = $request->input('phone') ?: Setting::get('notify_test_phone');

        if (! $to) {
            return back()->with('error', 'Set a test recipient phone first.');
        }

        $template = NotificationTemplate::where('key', 'test')->first();

        if (! $template) {
            return back()->with('error', 'The "test" template is missing. Re-run the seeder.');
        }

        $log = $notifier->sendWhatsApp($template, ['phone' => $to, 'name' => 'Admin'], [
            'environment' => app()->environment(),
        ]);

        if (! $log) {
            return back()->with('error', 'WhatsApp channel is disabled in Notification delivery settings.');
        }

        return back()->with(
            $log->status === 'failed' ? 'error' : 'success',
            match ($log->status) {
                'sent'      => "Test WhatsApp message sent to {$log->recipient}.",
                'simulated' => "Simulated only, nothing was sent. {$log->error}",
                default     => "Failed: {$log->error}",
            }
        );
    }

    public function verifyWhatsApp(WhatsAppService $whatsapp)
    {
        try {
            $whatsapp->verify();

            return back()->with('success', 'WhatsApp credentials verified with the provider.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function clearCache()
    {
        Setting::flush();
        Artisan::call('config:clear');
        Artisan::call('view:clear');

        return back()->with('success', 'Caches cleared. New settings are live.');
    }
}
