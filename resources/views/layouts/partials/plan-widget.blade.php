@php
    $plan = $tenant?->plan;
    $used = $tenant?->runs_used_this_month ?? 0;
    $cap  = $plan?->runs_per_month ?: 1;
    $pct  = min(100, round($used / $cap * 100));
@endphp
<div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
    <div class="flex items-center justify-between mb-1.5">
        <span class="text-xs font-medium text-slate-700">{{ $plan?->name ?? 'No plan' }}</span>
        @if($tenant?->onTrial())
            <span class="text-[10px] bg-amber-100 text-amber-700 rounded-full px-2 py-0.5">
                Trial · {{ $tenant->trial_ends_at->diffInDays(now()) }}d left
            </span>
        @endif
    </div>
    <div class="h-1.5 bg-slate-200 rounded-full overflow-hidden">
        <div class="h-full bar rounded-full {{ $pct > 85 ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $pct }}%"></div>
    </div>
    <p class="text-[11px] text-slate-500 mt-1.5">{{ number_format($used) }} / {{ number_format($cap) }} runs this month</p>
    @if($pct > 85)
        <a href="{{ route('billing.index') }}" class="mt-2 block text-center text-xs font-medium text-white rounded-lg py-2" style="background: var(--brand)">Upgrade plan</a>
    @endif
</div>
