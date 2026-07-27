<?php

namespace App\Services\Billing;

use App\Models\Invoice;
use App\Models\Organization;
use App\Models\Plan;
use App\Services\Notifications\NotificationService;
use App\Services\Notifications\Recipients;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

/**
 * Razorpay integration — INR, GST-inclusive invoicing, UPI/card/netbanking.
 *
 * Runs in "demo" mode when no keys are configured so the entire checkout flow
 * stays testable locally without a merchant account.
 */
class RazorpayService
{
    public function enabled(): bool
    {
        return (bool) (config('services.razorpay.key') && config('services.razorpay.secret'));
    }

    protected function api(): Api
    {
        return new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
    }

    /** GST-inclusive invoice for a plan purchase. */
    public function createInvoice(Organization $org, Plan $plan, string $cycle): Invoice
    {
        $amount = $cycle === 'annual' ? $plan->price_inr_annual : $plan->price_inr;
        $gst = (int) round($amount * config('geo.gst_percent', 18) / 100);

        return Invoice::create([
            'organization_id' => $org->id,
            'plan_id'         => $plan->id,
            'invoice_no'      => $this->nextInvoiceNo(),
            'amount_inr'      => $amount,
            'gst_inr'         => $gst,
            'total_inr'       => $amount + $gst,
            'billing_cycle'   => $cycle,
            'status'          => 'pending',
            'gateway'         => $this->enabled() ? 'razorpay' : 'demo',
        ]);
    }

    /**
     * Create the Razorpay order. Amounts are in paise.
     *
     * @return array{id:string,amount:int,currency:string}|null
     */
    public function createOrder(Invoice $invoice): ?array
    {
        if (! $this->enabled()) {
            return null;
        }

        try {
            $order = $this->api()->order->create([
                'receipt'  => $invoice->invoice_no,
                'amount'   => $invoice->total_inr * 100,
                'currency' => 'INR',
                'notes'    => [
                    'invoice_id'      => (string) $invoice->id,
                    'organization_id' => (string) $invoice->organization_id,
                    'plan'            => (string) $invoice->plan?->name,
                ],
            ]);

            $invoice->update(['gateway_ref' => $order['id']]);

            return [
                'id'       => $order['id'],
                'amount'   => (int) $order['amount'],
                'currency' => $order['currency'],
            ];
        } catch (\Throwable $e) {
            Log::error('Razorpay order creation failed', ['error' => $e->getMessage()]);

            throw new \RuntimeException('Could not start payment: '.$e->getMessage());
        }
    }

    /**
     * Verify the checkout signature returned by the browser.
     *
     * Never trust the client-side success callback without this — it is the
     * only thing standing between you and free subscriptions.
     */
    public function verifyPaymentSignature(array $payload): bool
    {
        if (! $this->enabled()) {
            return true; // demo mode
        }

        try {
            $this->api()->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $payload['razorpay_order_id'] ?? '',
                'razorpay_payment_id' => $payload['razorpay_payment_id'] ?? '',
                'razorpay_signature'  => $payload['razorpay_signature'] ?? '',
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::warning('Razorpay signature verification failed', ['error' => $e->getMessage()]);

            return false;
        }
    }

    /** Verify an inbound webhook using the shared secret. */
    public function verifyWebhookSignature(string $body, string $signature): bool
    {
        $secret = config('services.razorpay.webhook_secret');

        if (! $secret) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $body, $secret), $signature);
    }

    /** Mark paid and extend the subscription window. */
    public function activate(Invoice $invoice, ?string $paymentId = null): void
    {
        if ($invoice->status === 'paid') {
            return; // idempotent — webhooks and callbacks both land here
        }

        $invoice->update([
            'status'      => 'paid',
            'paid_at'     => now(),
            'gateway_ref' => $paymentId ?: $invoice->gateway_ref,
        ]);

        $org = $invoice->organization;

        // Extend from the current expiry if still active, else from today.
        $base = $org->plan_expires_at && $org->plan_expires_at->isFuture()
            ? $org->plan_expires_at
            : now();

        $org->update([
            'plan_id'         => $invoice->plan_id,
            'plan_status'     => 'active',
            'billing_cycle'   => $invoice->billing_cycle,
            'plan_expires_at' => $invoice->billing_cycle === 'annual'
                ? $base->copy()->addYear()
                : $base->copy()->addMonth(),
            'is_agency'       => (bool) $invoice->plan?->is_agency,
        ]);

        $org->refresh();

        app(NotificationService::class)->send('invoice_paid', Recipients::forOrganization($org), [
            'name'          => Recipients::forOrganization($org)['name'] ?? $org->name,
            'invoice_no'    => $invoice->invoice_no,
            'plan_name'     => $invoice->plan?->name,
            'billing_cycle' => $invoice->billing_cycle,
            'amount'        => number_format($invoice->amount_inr),
            'gst'           => number_format($invoice->gst_inr),
            'total'         => number_format($invoice->total_inr),
            'expires_at'    => $org->plan_expires_at?->format('d M Y'),
            'invoice_url'   => config('app.url').'/billing/invoice/'.$invoice->id,
        ], $org);
    }

    public function markFailed(Invoice $invoice): void
    {
        if ($invoice->status === 'paid') {
            return;
        }

        $invoice->update(['status' => 'failed']);

        $org = $invoice->organization;

        app(NotificationService::class)->send('payment_failed', Recipients::forOrganization($org), [
            'name'        => Recipients::forOrganization($org)['name'] ?? $org->name,
            'invoice_no'  => $invoice->invoice_no,
            'total'       => number_format($invoice->total_inr),
            'billing_url' => config('app.url').'/billing',
        ], $org);
    }

    protected function nextInvoiceNo(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';
        $count = Invoice::whereDate('created_at', today())->count() + 1;

        return $prefix.str_pad((string) $count, 5, '0', STR_PAD_LEFT);
    }
}
