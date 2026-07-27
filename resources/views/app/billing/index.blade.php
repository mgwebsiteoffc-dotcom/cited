@extends('layouts.app')
@section('title', 'Billing')
@section('heading', 'Billing & plans')

@section('content')
<div class="rounded-2xl bg-white border border-slate-200 p-4 mb-4">
    <div class="flex items-start justify-between gap-3 flex-wrap">
        <div>
            <p class="text-xs text-slate-500">Current plan</p>
            <p class="text-lg font-semibold text-slate-900">{{ $org->plan?->name ?? 'None' }}</p>
            <p class="text-xs text-slate-500 mt-1">
                @if($org->onTrial())
                    Trial ends {{ $org->trial_ends_at->format('d M Y') }}
                @elseif($org->plan_expires_at)
                    Renews {{ $org->plan_expires_at->format('d M Y') }}
                @endif
            </p>
        </div>
        <div class="text-right">
            <p class="text-xs text-slate-500">Runs used</p>
            <p class="text-lg font-semibold text-slate-900">
                {{ number_format($org->runs_used_this_month) }} / {{ number_format($org->plan?->runs_per_month ?? 0) }}
            </p>
        </div>
    </div>
</div>

<h2 class="text-sm font-semibold text-slate-900 mb-3 px-1">Change plan</h2>
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    @foreach($plans as $p)
        <div class="rounded-2xl bg-white border-2 p-4 flex flex-col {{ $org->plan_id === $p->id ? '' : 'border-slate-200' }}"
             @if($org->plan_id === $p->id) style="border-color: var(--brand)" @endif>
            @if($p->is_featured)
                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full self-start mb-2 text-white" style="background: var(--brand)">POPULAR</span>
            @endif
            <h3 class="font-semibold text-slate-900">{{ $p->name }}</h3>
            <p class="text-2xl font-bold text-slate-900 mt-1">
                ₹{{ number_format($p->price_inr) }}<span class="text-xs font-normal text-slate-500">/mo</span>
            </p>
            <p class="text-[11px] text-slate-400">+ {{ config('geo.gst_percent') }}% GST</p>

            <ul class="text-xs text-slate-600 space-y-1.5 mt-3 flex-1">
                <li>{{ $p->max_prompts }} prompts</li>
                <li>{{ $p->max_engines }} AI engines</li>
                <li>{{ $p->cadenceLabel() }} tracking</li>
                <li>{{ $p->max_competitors }} competitors</li>
                <li>{{ $p->max_projects }} brand{{ $p->max_projects > 1 ? 's' : '' }}</li>
                <li>Unlimited seats</li>
                @if($p->action_center)<li class="font-medium text-slate-800">Action center</li>@endif
                @if($p->white_label)<li class="font-medium text-slate-800">White-label reports</li>@endif
            </ul>

            @if($org->plan_id === $p->id)
                <span class="mt-3 text-center text-xs font-medium text-slate-400 py-2.5">Current plan</span>
            @else
                <form method="POST" action="{{ route('billing.subscribe') }}" class="mt-3 space-y-2">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $p->id }}">
                    <select name="cycle" class="w-full rounded-lg border-slate-300 text-xs py-2">
                        <option value="monthly">Monthly · ₹{{ number_format($p->price_inr) }}</option>
                        <option value="annual">Annual · ₹{{ number_format($p->price_inr_annual) }} (2 months free)</option>
                    </select>
                    <button class="tap w-full rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Choose</button>
                </form>
            @endif
        </div>
    @endforeach
</div>

<h2 class="text-sm font-semibold text-slate-900 mb-3 px-1">Invoices</h2>
<div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
    @forelse($invoices as $inv)
        <div class="p-3 flex items-center gap-3">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-900">{{ $inv->invoice_no }}</p>
                <p class="text-xs text-slate-500">{{ $inv->created_at->format('d M Y') }} · {{ ucfirst($inv->billing_cycle) }}</p>
            </div>
            <span class="text-sm font-semibold tabular-nums">₹{{ number_format($inv->total_inr) }}</span>
            <span class="text-[10px] px-2 py-1 rounded font-medium {{ $inv->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                {{ strtoupper($inv->status) }}
            </span>
            <a href="{{ route('billing.invoice', $inv) }}" class="tap grid place-items-center text-slate-400 hover:text-slate-600" aria-label="View">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    @empty
        <p class="p-6 text-center text-sm text-slate-400">No invoices yet.</p>
    @endforelse
</div>
@endsection
