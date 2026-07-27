<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Plan;
use App\Services\Billing\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BillingController extends Controller
{
    public function __construct(protected RazorpayService $razorpay) {}

    public function index()
    {
        $org = auth()->user()->organization;
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        $invoices = $org->invoices()->latest()->limit(12)->get();
        $gatewayLive = $this->razorpay->enabled();

        return view('app.billing.index', compact('org', 'plans', 'invoices', 'gatewayLive'));
    }

    /** Creates the invoice, then either opens Razorpay checkout or completes in demo mode. */
    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'cycle'   => ['required', 'in:monthly,annual'],
        ]);

        $org = auth()->user()->organization;
        $plan = Plan::findOrFail($data['plan_id']);

        $invoice = $this->razorpay->createInvoice($org, $plan, $data['cycle']);

        // Free plan — nothing to collect.
        if ($invoice->total_inr === 0) {
            $this->razorpay->activate($invoice);

            return redirect()->route('billing.index')->with('success', 'Plan activated.');
        }

        if (! $this->razorpay->enabled()) {
            // Demo mode: no keys configured, activate immediately so the flow is testable.
            $this->razorpay->activate($invoice);

            return redirect()->route('billing.index')->with(
                'success',
                "Demo mode: {$plan->name} activated without payment. Add Razorpay keys to collect real payments."
            );
        }

        try {
            $order = $this->razorpay->createOrder($invoice);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return view('app.billing.checkout', [
            'invoice'  => $invoice,
            'order'    => $order,
            'plan'     => $plan,
            'org'      => $org,
            'razorKey' => config('services.razorpay.key'),
        ]);
    }

    /** Browser callback after Razorpay checkout. Signature is verified server-side. */
    public function callback(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->organization_id === auth()->user()->organization_id, 403);

        $payload = $request->validate([
            'razorpay_order_id'   => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature'  => ['required', 'string'],
        ]);

        if (! $this->razorpay->verifyPaymentSignature($payload)) {
            $this->razorpay->markFailed($invoice);

            return redirect()->route('billing.index')
                ->with('error', 'Payment verification failed. If money was deducted it will be auto-refunded.');
        }

        $this->razorpay->activate($invoice, $payload['razorpay_payment_id']);

        return redirect()->route('billing.index')
            ->with('success', "Payment received. {$invoice->plan?->name} is now active.");
    }

    /**
     * Razorpay webhook — the authoritative source of truth.
     *
     * The browser callback can be lost (tab closed, network drop); the webhook
     * is what guarantees a paid customer actually gets provisioned.
     */
    public function webhook(Request $request)
    {
        $signature = $request->header('X-Razorpay-Signature', '');
        $body = $request->getContent();

        if (! $this->razorpay->verifyWebhookSignature($body, $signature)) {
            Log::warning('Rejected Razorpay webhook: bad signature');

            return response()->json(['status' => 'invalid signature'], 400);
        }

        $payload = $request->json()->all();
        $event = $payload['event'] ?? '';

        $entity = $payload['payload']['payment']['entity'] ?? [];
        $invoiceId = $entity['notes']['invoice_id'] ?? null;
        $invoice = $invoiceId ? Invoice::find($invoiceId) : null;

        if (! $invoice) {
            // Fall back to matching on the order id we stored.
            $orderId = $entity['order_id'] ?? null;
            $invoice = $orderId ? Invoice::where('gateway_ref', $orderId)->first() : null;
        }

        if (! $invoice) {
            return response()->json(['status' => 'invoice not found'], 200);
        }

        match ($event) {
            'payment.captured' => $this->razorpay->activate($invoice, $entity['id'] ?? null),
            'payment.failed'   => $this->razorpay->markFailed($invoice),
            default            => null,
        };

        return response()->json(['status' => 'ok']);
    }

    public function invoice(Invoice $invoice)
    {
        abort_unless($invoice->organization_id === auth()->user()->organization_id, 403);

        return view('app.billing.invoice', compact('invoice'));
    }
}
