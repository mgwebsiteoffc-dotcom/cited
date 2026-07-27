<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use App\Services\Billing\RazorpayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    protected function setup2(): array
    {
        $plan = Plan::create([
            'name' => 'Growth', 'slug' => 'growth-'.uniqid(),
            'price_inr' => 12999, 'price_inr_annual' => 129990,
            'max_projects' => 2, 'max_prompts' => 75, 'max_competitors' => 5, 'max_engines' => 4,
            'runs_per_month' => 4800, 'cadence' => 'twice_weekly', 'action_center' => true,
        ]);

        $org = Organization::create([
            'name' => 'Org', 'slug' => 'org-'.uniqid(), 'plan_status' => 'trialing',
        ]);

        $user = User::create([
            'organization_id' => $org->id, 'name' => 'U', 'email' => 'b'.uniqid().'@x.com',
            'password' => 'password', 'role' => 'owner',
        ]);

        return [$plan, $org, $user];
    }

    public function test_gst_is_calculated_correctly(): void
    {
        [$plan, $org] = $this->setup2();

        $invoice = app(RazorpayService::class)->createInvoice($org, $plan, 'monthly');

        $this->assertSame(12999, $invoice->amount_inr);
        $this->assertSame(2340, $invoice->gst_inr);        // 18% of 12999 = 2339.82 -> 2340
        $this->assertSame(15339, $invoice->total_inr);
    }

    public function test_annual_billing_uses_annual_price(): void
    {
        [$plan, $org] = $this->setup2();

        $invoice = app(RazorpayService::class)->createInvoice($org, $plan, 'annual');

        $this->assertSame(129990, $invoice->amount_inr);
        $this->assertSame(23398, $invoice->gst_inr);
        $this->assertSame(153388, $invoice->total_inr);
    }

    public function test_activation_sets_plan_and_expiry(): void
    {
        [$plan, $org] = $this->setup2();
        $service = app(RazorpayService::class);

        $invoice = $service->createInvoice($org, $plan, 'monthly');
        $service->activate($invoice, 'pay_TEST123');

        $org->refresh();

        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame('active', $org->plan_status);
        $this->assertSame($plan->id, $org->plan_id);
        $this->assertTrue($org->plan_expires_at->isFuture());
    }

    /** Webhooks retry — double-activating must not grant double time. */
    public function test_activation_is_idempotent(): void
    {
        [$plan, $org] = $this->setup2();
        $service = app(RazorpayService::class);

        $invoice = $service->createInvoice($org, $plan, 'monthly');

        $service->activate($invoice, 'pay_1');
        $firstExpiry = $org->fresh()->plan_expires_at;

        $service->activate($invoice, 'pay_1');
        $secondExpiry = $org->fresh()->plan_expires_at;

        $this->assertEquals($firstExpiry->toDateTimeString(), $secondExpiry->toDateTimeString());
    }

    /** Renewals should extend from the existing expiry, not truncate it. */
    public function test_renewal_extends_from_current_expiry(): void
    {
        [$plan, $org] = $this->setup2();
        $service = app(RazorpayService::class);

        $org->update(['plan_expires_at' => now()->addDays(20), 'plan_status' => 'active']);

        $invoice = $service->createInvoice($org, $plan, 'monthly');
        $service->activate($invoice);

        $org->refresh();

        $this->assertGreaterThan(45, now()->diffInDays($org->plan_expires_at));
    }

    public function test_webhook_rejects_bad_signature(): void
    {
        config(['services.razorpay.webhook_secret' => 'whsec_test']);

        $this->postJson('/webhooks/razorpay', ['event' => 'payment.captured'], [
            'X-Razorpay-Signature' => 'obviously-wrong',
        ])->assertStatus(400);
    }

    public function test_webhook_activates_plan_with_valid_signature(): void
    {
        config(['services.razorpay.webhook_secret' => 'whsec_test']);

        [$plan, $org] = $this->setup2();
        $invoice = app(RazorpayService::class)->createInvoice($org, $plan, 'monthly');

        $payload = [
            'event' => 'payment.captured',
            'payload' => ['payment' => ['entity' => [
                'id' => 'pay_ABC', 'order_id' => 'order_ABC',
                'notes' => ['invoice_id' => (string) $invoice->id],
            ]]],
        ];

        $body = json_encode($payload);
        $sig = hash_hmac('sha256', $body, 'whsec_test');

        $this->call('POST', '/webhooks/razorpay', [], [], [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_RAZORPAY_SIGNATURE' => $sig],
            $body
        )->assertOk();

        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame('active', $org->fresh()->plan_status);
    }

    public function test_webhook_marks_failed_payments(): void
    {
        config(['services.razorpay.webhook_secret' => 'whsec_test']);

        [$plan, $org] = $this->setup2();
        $invoice = app(RazorpayService::class)->createInvoice($org, $plan, 'monthly');

        $payload = [
            'event' => 'payment.failed',
            'payload' => ['payment' => ['entity' => [
                'id' => 'pay_F', 'notes' => ['invoice_id' => (string) $invoice->id],
            ]]],
        ];

        $body = json_encode($payload);
        $sig = hash_hmac('sha256', $body, 'whsec_test');

        $this->call('POST', '/webhooks/razorpay', [], [], [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_X_RAZORPAY_SIGNATURE' => $sig],
            $body
        )->assertOk();

        $this->assertSame('failed', $invoice->fresh()->status);
    }

    public function test_demo_mode_activates_without_gateway(): void
    {
        config(['services.razorpay.key' => null, 'services.razorpay.secret' => null]);

        [$plan, $org, $user] = $this->setup2();

        $this->actingAs($user)
            ->post('/billing/subscribe', ['plan_id' => $plan->id, 'cycle' => 'monthly'])
            ->assertRedirect(route('billing.index'));

        $this->assertSame('active', $org->fresh()->plan_status);
    }

    public function test_invoices_are_tenant_isolated(): void
    {
        [$planA, $orgA, $userA] = $this->setup2();
        [$planB, $orgB] = $this->setup2();

        $invoiceB = app(RazorpayService::class)->createInvoice($orgB, $planB, 'monthly');

        $this->actingAs($userA)->get("/billing/invoice/{$invoiceB->id}")->assertForbidden();
    }
}
