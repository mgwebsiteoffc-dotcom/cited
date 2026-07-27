<?php

namespace Tests\Feature;

use App\Models\NotificationLog;
use App\Models\NotificationTemplate;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use App\Services\Notifications\NotificationService;
use App\Services\Notifications\Recipients;
use App\Services\Notifications\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\NotificationTemplateSeeder::class);
    }

    protected function org(): Organization
    {
        $plan = Plan::create([
            'name' => 'P', 'slug' => 'p-'.uniqid(), 'price_inr' => 1, 'price_inr_annual' => 1,
            'max_projects' => 3, 'max_prompts' => 10, 'max_competitors' => 2, 'max_engines' => 2,
            'runs_per_month' => 100, 'cadence' => 'weekly',
        ]);

        $org = Organization::create([
            'name' => 'Org', 'slug' => 'o-'.uniqid(), 'plan_id' => $plan->id, 'plan_status' => 'active',
        ]);

        User::create([
            'organization_id' => $org->id, 'name' => 'Owner', 'email' => 'own'.uniqid().'@x.com',
            'phone' => '9876543210', 'password' => 'password', 'role' => 'owner',
        ]);

        return $org->fresh();
    }

    // ---------------- The safety gate ----------------

    /** THE critical guarantee: nothing is delivered outside production. */
    public function test_nothing_is_sent_when_not_in_production(): void
    {
        Mail::fake();
        Setting::put('notifications_live', '1');

        $this->app['env'] = 'local';

        $result = app(NotificationService::class)->send('welcome', [
            'email' => 'real@customer.com', 'phone' => '9876543210', 'name' => 'Real Customer',
        ], ['name' => 'Real Customer', 'trial_days' => 14]);

        Mail::assertNothingSent();

        $this->assertSame('simulated', $result['email']->status);
        $this->assertSame('simulated', $result['whatsapp']->status);
        $this->assertStringContainsString('APP_ENV', $result['email']->error);
    }

    /** Even in production, the admin toggle must be on. */
    public function test_nothing_is_sent_when_delivery_mode_is_off(): void
    {
        Mail::fake();
        Setting::put('notifications_live', '0');

        $this->app['env'] = 'production';

        $result = app(NotificationService::class)->send('welcome', [
            'email' => 'real@customer.com', 'name' => 'X',
        ], ['name' => 'X']);

        Mail::assertNothingSent();
        $this->assertSame('simulated', $result['email']->status);
        $this->assertStringContainsString('Simulate', $result['email']->error);
    }

    public function test_email_is_sent_when_both_gates_open(): void
    {
        // Mail::fake() does not intercept Mail::html(), so use the array
        // transport and inspect what the mailer actually accepted.
        config(['mail.default' => 'array', 'notifications.email_enabled' => true]);

        Setting::put('notifications_live', '1');
        $this->app['env'] = 'production';

        $result = app(NotificationService::class)->send('welcome', [
            'email' => 'real@customer.com', 'name' => 'X',
        ], ['name' => 'X', 'trial_days' => 14]);

        $this->assertSame('sent', $result['email']->status);
        $this->assertNotNull($result['email']->sent_at);
        $sent = \Illuminate\Support\Facades\Mail::mailer('array')->getSymfonyTransport()->messages();
        $this->assertNotEmpty($sent, 'The mailer should have accepted a message.');
    }

    /** Simulated messages must still record full content for review. */
    public function test_simulated_messages_are_logged_with_rendered_content(): void
    {
        $this->app['env'] = 'local';

        app(NotificationService::class)->send('welcome', [
            'email' => 'a@b.com', 'phone' => '9876543210', 'name' => 'Asha',
        ], ['name' => 'Asha', 'trial_days' => 14]);

        $log = NotificationLog::where('channel', 'email')->first();

        $this->assertNotNull($log);
        $this->assertStringContainsString('Asha', $log->subject);
        $this->assertStringContainsString('Asha', $log->body);
        $this->assertSame('local', $log->environment);
    }

    // ---------------- Rendering ----------------

    public function test_placeholders_are_replaced(): void
    {
        $out = app(NotificationService::class)->render(
            'Hi {{ name }}, score is {{ aiv }}',
            ['name' => 'Ravi', 'aiv' => '42.5']
        );

        $this->assertSame('Hi Ravi, score is 42.5', $out);
    }

    public function test_unknown_placeholders_render_empty_not_literal(): void
    {
        $out = app(NotificationService::class)->render('Hi {{ nope }}!', []);

        $this->assertSame('Hi !', $out);
    }

    // ---------------- WhatsApp numbers ----------------

    public function test_indian_numbers_are_normalized_to_e164(): void
    {
        $w = app(WhatsAppService::class);

        $this->assertSame('919876543210', $w->normalizeNumber('9876543210'));
        $this->assertSame('919876543210', $w->normalizeNumber('09876543210'));
        $this->assertSame('919876543210', $w->normalizeNumber('+91 98765 43210'));
        $this->assertSame('919876543210', $w->normalizeNumber('0091-9876543210'));
    }

    public function test_invalid_numbers_are_rejected(): void
    {
        $w = app(WhatsAppService::class);

        $this->assertNull($w->normalizeNumber('123'));
        $this->assertNull($w->normalizeNumber(''));
        $this->assertNull($w->normalizeNumber(null));
    }

    public function test_invalid_recipient_is_logged_as_failed_not_sent(): void
    {
        $this->app['env'] = 'production';
        Setting::put('notifications_live', '1');

        $template = NotificationTemplate::where('key', 'test')->first();

        $log = app(NotificationService::class)->sendWhatsApp($template, ['phone' => '123'], []);

        $this->assertSame('failed', $log->status);
        $this->assertStringContainsString('Invalid phone', $log->error);
    }

    // ---------------- Recipient routing ----------------

    /** An agency's client should hear about their own brand. */
    public function test_brand_contact_takes_priority_over_workspace_owner(): void
    {
        $org = $this->org();

        $project = $org->projects()->create([
            'brand_name' => 'B', 'domain' => 'b.in',
            'contact_email' => 'client@brand.in', 'contact_phone' => '9123456789',
            'contact_name' => 'Client Person',
        ]);

        $to = Recipients::forProject($project);

        $this->assertSame('client@brand.in', $to['email']);
        $this->assertSame('Client Person', $to['name']);
    }

    public function test_falls_back_to_owner_when_no_brand_contact(): void
    {
        $org = $this->org();
        $owner = $org->users()->first();

        $project = $org->projects()->create(['brand_name' => 'B', 'domain' => 'b2.in']);

        $this->assertSame($owner->email, Recipients::forProject($project)['email']);
    }

    public function test_disabled_notifications_yield_no_recipient(): void
    {
        $org = $this->org();

        $project = $org->projects()->create([
            'brand_name' => 'B', 'domain' => 'b3.in',
            'contact_email' => 'x@y.com', 'notifications_enabled' => false,
        ]);

        $this->assertTrue(Recipients::isEmpty(Recipients::forProject($project)));
    }

    // ---------------- Settings ----------------

    public function test_secrets_are_encrypted_at_rest(): void
    {
        Setting::put('openai_key', 'sk-supersecret-value', 'ai', true);

        $raw = \DB::table('settings')->where('key', 'openai_key')->value('value');

        $this->assertStringNotContainsString('sk-supersecret-value', $raw);
        $this->assertSame('sk-supersecret-value', Setting::get('openai_key'));
    }

    /** A blank secret submit must not wipe a working credential. */
    public function test_blank_secret_does_not_overwrite_existing(): void
    {
        Setting::put('razorpay_secret', 'live_secret', 'payment', true);
        Setting::put('razorpay_secret', '', 'payment', true);

        $this->assertSame('live_secret', Setting::get('razorpay_secret'));
    }

    public function test_settings_cache_busts_on_write(): void
    {
        Setting::put('site_name', 'First');
        $this->assertSame('First', Setting::get('site_name'));

        Setting::put('site_name', 'Second');
        $this->assertSame('Second', Setting::get('site_name'));
    }

    public function test_missing_template_does_not_throw(): void
    {
        $result = app(NotificationService::class)->send('does_not_exist', ['email' => 'a@b.com']);

        $this->assertNull($result['email']);
        $this->assertNull($result['whatsapp']);
    }

    // ---------------- Admin access ----------------

    public function test_admin_can_view_settings_and_templates(): void
    {
        $admin = User::create([
            'name' => 'Root', 'email' => 'root'.uniqid().'@x.com',
            'password' => 'password', 'role' => 'super_admin',
        ]);

        foreach (['general', 'mail', 'whatsapp', 'ai', 'payment', 'notifications'] as $g) {
            $this->actingAs($admin)->get("/admin/settings?group={$g}")->assertOk();
        }

        $this->actingAs($admin)->get('/admin/notifications')->assertOk();
        $this->actingAs($admin)->get('/admin/notifications/logs')->assertOk();
    }

    public function test_tenant_cannot_reach_notification_settings(): void
    {
        $org = $this->org();

        $this->actingAs($org->users()->first())
            ->get('/admin/settings')
            ->assertForbidden();
    }

    public function test_dev_mode_banner_is_shown_to_admin(): void
    {
        $admin = User::create([
            'name' => 'Root', 'email' => 'r'.uniqid().'@x.com',
            'password' => 'password', 'role' => 'super_admin',
        ]);

        $this->actingAs($admin)
            ->get('/admin/settings')
            ->assertSee('Development mode', false);
    }
}
