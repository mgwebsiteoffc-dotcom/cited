<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\NotificationTemplate;
use App\Models\Setting;
use App\Services\Notifications\NotificationService;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    // ---------------- Templates ----------------

    public function index(NotificationService $notifier)
    {
        return view('admin.notifications.index', [
            'templates'        => NotificationTemplate::orderBy('name')->get(),
            'isLive'           => $notifier->isLive(),
            'simulationReason' => $notifier->simulationReason(),
        ]);
    }

    public function edit(NotificationTemplate $template, NotificationService $notifier)
    {
        return view('admin.notifications.edit', [
            'template'         => $template,
            'isLive'           => $notifier->isLive(),
            'simulationReason' => $notifier->simulationReason(),
        ]);
    }

    public function update(Request $request, NotificationTemplate $template)
    {
        $data = $request->validate([
            'name'                   => ['required', 'string', 'max:120'],
            'description'            => ['nullable', 'string', 'max:400'],
            'channel'                => ['required', 'in:email,whatsapp,both'],
            'subject'                => ['nullable', 'string', 'max:250'],
            'body_html'              => ['nullable', 'string'],
            'whatsapp_body'          => ['nullable', 'string', 'max:4000'],
            'whatsapp_template_name' => ['nullable', 'string', 'max:120'],
        ]);

        $data['email_enabled'] = $request->boolean('email_enabled');
        $data['whatsapp_enabled'] = $request->boolean('whatsapp_enabled');

        $template->update($data);

        return back()->with('success', 'Template saved.');
    }

    /** Render with sample data so the admin sees the real output. */
    public function preview(NotificationTemplate $template, NotificationService $notifier)
    {
        $sample = $this->sampleData($template);

        return view('admin.notifications.preview', [
            'template' => $template,
            'subject'  => $notifier->render($template->subject ?? '', $sample),
            'html'     => $notifier->render($template->body_html ?? '', $sample),
            'whatsapp' => $notifier->render($template->whatsapp_body ?? '', $sample),
        ]);
    }

    public function test(Request $request, NotificationTemplate $template, NotificationService $notifier)
    {
        $email = $request->input('email') ?: Setting::get('notify_test_recipient');
        $phone = $request->input('phone') ?: Setting::get('notify_test_phone');

        if (! $email && ! $phone) {
            return back()->with('error', 'Add a test email or phone in Settings → Notification delivery.');
        }

        $result = $notifier->send($template->key, [
            'email' => $email,
            'phone' => $phone,
            'name'  => 'Admin',
        ], $this->sampleData($template));

        $parts = [];

        foreach (['email', 'whatsapp'] as $channel) {
            if ($log = $result[$channel]) {
                $parts[] = ucfirst($channel).': '.$log->status;
            }
        }

        if (! $parts) {
            return back()->with('error', 'Nothing sent — both channels are disabled or no recipient was resolved.');
        }

        $msg = implode(' · ', $parts);

        if (! $notifier->isLive()) {
            $msg .= ' — simulated only. '.$notifier->simulationReason();
        }

        return back()->with('success', $msg);
    }

    // ---------------- Delivery log ----------------

    public function logs(Request $request, NotificationService $notifier)
    {
        $logs = NotificationLog::query()
            ->when($request->get('channel'), fn ($q, $c) => $q->where('channel', $c))
            ->when($request->get('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($request->get('q'), fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('recipient', 'like', "%$s%")
                ->orWhere('subject', 'like', "%$s%")))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $counts = [
            'sent'      => NotificationLog::where('status', 'sent')->count(),
            'simulated' => NotificationLog::where('status', 'simulated')->count(),
            'failed'    => NotificationLog::where('status', 'failed')->count(),
        ];

        return view('admin.notifications.logs', [
            'logs'             => $logs,
            'counts'           => $counts,
            'isLive'           => $notifier->isLive(),
            'simulationReason' => $notifier->simulationReason(),
        ]);
    }

    public function showLog(NotificationLog $log)
    {
        return view('admin.notifications.log-show', compact('log'));
    }

    public function clearLogs()
    {
        NotificationLog::where('created_at', '<', now()->subDays(30))->delete();

        return back()->with('success', 'Logs older than 30 days deleted.');
    }

    // -----------------------------------------------------------------

    protected function sampleData(NotificationTemplate $template): array
    {
        return [
            'name'          => 'Priya Sharma',
            'email'         => 'priya@brand.in',
            'company'       => 'Demo Agency',
            'workspace'     => 'Demo Agency',
            'inviter'       => 'Rahul Verma',
            'brand_name'    => 'Minimalist',
            'domain'        => 'beminimalist.co',
            'trial_days'    => 14,
            'aiv'           => '36.0',
            'presence'      => '44',
            'sov'           => '17',
            'owned_share'   => '2.8',
            'score'         => '21.1',
            'open_actions'  => 7,
            'previous_aiv'  => '42.5',
            'drop'          => '15',
            'invoice_no'    => 'INV-'.now()->format('Ymd').'-00001',
            'plan_name'     => 'Growth',
            'billing_cycle' => 'monthly',
            'amount'        => '12,999',
            'gst'           => '2,340',
            'total'         => '15,339',
            'expires_at'    => now()->addMonth()->format('d M Y'),
            'days_left'     => 3,
            'trial_ends'    => now()->addDays(3)->format('d M Y'),
            'prompts'       => 20,
            'citations'     => 921,
            'environment'   => app()->environment(),
            'report_url'    => config('app.url').'/projects/1/report',
            'invoice_url'   => config('app.url').'/billing',
            'billing_url'   => config('app.url').'/billing',
        ];
    }
}
