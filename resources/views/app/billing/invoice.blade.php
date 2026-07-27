@extends('layouts.app')
@section('title', 'Invoice')
@section('heading', $invoice->invoice_no)

@section('content')
<div class="max-w-2xl rounded-2xl bg-white border border-slate-200 p-5 sm:p-8">
    <div class="flex justify-between items-start mb-6 flex-wrap gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ config('app.name') }}</h2>
            <p class="text-xs text-slate-500 mt-1">Tax Invoice</p>
        </div>
        <div class="text-right text-xs text-slate-500">
            <p class="font-semibold text-slate-900 text-sm">{{ $invoice->invoice_no }}</p>
            <p>{{ $invoice->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <div class="mb-6">
        <p class="text-xs text-slate-500 mb-1">Billed to</p>
        <p class="font-medium text-slate-900">{{ $invoice->organization->name }}</p>
        @if($invoice->organization->gstin)<p class="text-xs text-slate-500">GSTIN: {{ $invoice->organization->gstin }}</p>@endif
    </div>

    <table class="w-full text-sm mb-6">
        <thead><tr class="border-b border-slate-200 text-left text-xs text-slate-500">
            <th class="pb-2">Description</th><th class="pb-2 text-right">Amount</th>
        </tr></thead>
        <tbody>
            <tr><td class="py-3">{{ $invoice->plan?->name }} plan · {{ ucfirst($invoice->billing_cycle) }}</td>
                <td class="py-3 text-right tabular-nums">₹{{ number_format($invoice->amount_inr) }}</td></tr>
            <tr class="border-t border-slate-100"><td class="py-2 text-slate-500">GST ({{ config('geo.gst_percent') }}%)</td>
                <td class="py-2 text-right tabular-nums text-slate-500">₹{{ number_format($invoice->gst_inr) }}</td></tr>
            <tr class="border-t-2 border-slate-900 font-bold"><td class="py-3">Total</td>
                <td class="py-3 text-right tabular-nums">₹{{ number_format($invoice->total_inr) }}</td></tr>
        </tbody>
    </table>

    <span class="inline-block text-xs px-3 py-1.5 rounded-full font-medium {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
        {{ strtoupper($invoice->status) }}
        @if($invoice->paid_at) · {{ $invoice->paid_at->format('d M Y') }} @endif
    </span>

    <button onclick="window.print()" class="no-print tap mt-6 px-5 rounded-lg border border-slate-300 text-sm font-medium block">Print / Save PDF</button>
</div>
@endsection
