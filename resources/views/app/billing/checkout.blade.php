@extends('layouts.app')

@section('title', 'Checkout')
@section('heading', 'Complete payment')

@section('content')
<div class="max-w-md mx-auto">
    <div class="rounded-2xl bg-white border border-slate-200 p-5">
        <h2 class="font-semibold text-slate-900">{{ $plan->name }} plan</h2>
        <p class="text-sm text-slate-500">{{ ucfirst($invoice->billing_cycle) }} billing</p>

        <table class="w-full text-sm mt-4">
            <tbody>
                <tr>
                    <td class="py-2 text-slate-600">Subtotal</td>
                    <td class="py-2 text-right tabular-nums">₹{{ number_format($invoice->amount_inr) }}</td>
                </tr>
                <tr class="border-t border-slate-100">
                    <td class="py-2 text-slate-600">GST ({{ config('geo.gst_percent') }}%)</td>
                    <td class="py-2 text-right tabular-nums text-slate-600">₹{{ number_format($invoice->gst_inr) }}</td>
                </tr>
                <tr class="border-t-2 border-slate-900 font-bold">
                    <td class="py-3">Total</td>
                    <td class="py-3 text-right tabular-nums">₹{{ number_format($invoice->total_inr) }}</td>
                </tr>
            </tbody>
        </table>

        <button id="payBtn"
                class="tap w-full mt-5 rounded-xl text-white font-medium" style="background: var(--brand)">
            Pay ₹{{ number_format($invoice->total_inr) }}
        </button>

        <p class="text-xs text-slate-400 text-center mt-3">
            UPI · Cards · Netbanking · Wallets — secured by Razorpay
        </p>

        <p class="text-[11px] text-slate-400 text-center mt-2">
            Invoice {{ $invoice->invoice_no }}
        </p>
    </div>

    <form id="cbForm" method="POST" action="{{ route('billing.callback', $invoice) }}" class="hidden">
        @csrf
        <input type="hidden" name="razorpay_order_id" id="f_order">
        <input type="hidden" name="razorpay_payment_id" id="f_payment">
        <input type="hidden" name="razorpay_signature" id="f_signature">
    </form>
</div>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const options = {
        key: @json($razorKey),
        amount: @json($order['amount']),
        currency: @json($order['currency']),
        name: @json($org->displayBrand()),
        description: @json($plan->name . ' plan — ' . ucfirst($invoice->billing_cycle)),
        order_id: @json($order['id']),
        prefill: {
            name:    @json(auth()->user()->name),
            email:   @json(auth()->user()->email),
            contact: @json(auth()->user()->phone ?? ''),
        },
        notes: { invoice_no: @json($invoice->invoice_no) },
        theme: { color: @json($org->displayColor()) },
        handler: function (response) {
            // The webhook is the source of truth; this just gives instant feedback.
            document.getElementById('f_order').value     = response.razorpay_order_id;
            document.getElementById('f_payment').value   = response.razorpay_payment_id;
            document.getElementById('f_signature').value = response.razorpay_signature;
            document.getElementById('cbForm').submit();
        },
        modal: {
            ondismiss: function () {
                document.getElementById('payBtn').disabled = false;
                document.getElementById('payBtn').textContent = 'Pay ₹{{ number_format($invoice->total_inr) }}';
            }
        }
    };

    const rzp = new Razorpay(options);

    rzp.on('payment.failed', function (resp) {
        alert('Payment failed: ' + (resp.error?.description || 'unknown error'));
    });

    document.getElementById('payBtn').addEventListener('click', function () {
        this.disabled = true;
        this.textContent = 'Opening payment…';
        rzp.open();
    });

    // Auto-open on mobile where an extra tap is friction.
    if (window.matchMedia('(max-width: 640px)').matches) {
        setTimeout(() => rzp.open(), 400);
    }
</script>
@endpush
