@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Overview')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
    @foreach([
        ['MRR', '₹'.number_format($stats['mrr']), 'text-emerald-600'],
        ['Total revenue', '₹'.number_format($stats['revenue']), 'text-slate-900'],
        ['Workspaces', number_format($stats['orgs']), 'text-slate-900'],
        ['On trial', number_format($stats['trialing']), 'text-amber-600'],
        ['Users', number_format($stats['users']), 'text-slate-900'],
        ['Brands tracked', number_format($stats['projects']), 'text-slate-900'],
        ['Runs (30d)', number_format($stats['runs_30d']), 'text-slate-900'],
        ['Leads', number_format($stats['leads']), 'text-brand-600'],
    ] as [$label, $value, $color])
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <p class="text-xs text-slate-500">{{ $label }}</p>
            <p class="text-xl sm:text-2xl font-bold mt-1 {{ $color }}">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="rounded-2xl bg-white border border-slate-200 p-4 mb-4">
    <h2 class="font-semibold text-slate-900 text-sm mb-1">Margin watch</h2>
    <p class="text-xs text-slate-500 mb-3">Provider spend over the last 30 days vs revenue</p>
    <div class="grid grid-cols-3 gap-4 text-center">
        <div>
            <p class="text-xs text-slate-500">Infra cost</p>
            <p class="text-lg font-bold text-rose-600">${{ number_format($cost30d, 2) }}</p>
        </div>
        <div>
            <p class="text-xs text-slate-500">MRR</p>
            <p class="text-lg font-bold text-emerald-600">₹{{ number_format($stats['mrr']) }}</p>
        </div>
        <div>
            <p class="text-xs text-slate-500">Gross margin</p>
            @php
                $costInr = $cost30d * 88;
                $margin = $stats['mrr'] > 0 ? round((1 - $costInr / $stats['mrr']) * 100, 1) : 0;
            @endphp
            <p class="text-lg font-bold {{ $margin >= 70 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $margin }}%</p>
        </div>
    </div>
    <p class="text-[11px] text-slate-400 mt-3">Target 80%+. Below 70%, cut sample counts or cadence — never price.</p>
</div>

<div class="grid lg:grid-cols-2 gap-4">
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-3">Plan distribution</h2>
        @php $totalOrgs = $planSplit->sum('n') ?: 1; @endphp
        <div class="space-y-2.5">
            @foreach($planSplit as $p)
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <span class="text-slate-700">{{ $p->name ?? 'No plan' }}</span>
                        <span class="text-slate-500">{{ $p->n }}</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-brand-500 rounded-full" style="width: {{ $p->n / $totalOrgs * 100 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-3">Recent workspaces</h2>
        <div class="space-y-2">
            @foreach($recentOrgs as $o)
                <a href="{{ route('admin.organizations.show', $o) }}" class="flex items-center gap-3 p-2 rounded-lg hover:bg-slate-50">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-slate-900 truncate">{{ $o->name }}</p>
                        <p class="text-xs text-slate-500">{{ $o->plan?->name ?? '—' }} · {{ $o->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="text-[10px] px-2 py-0.5 rounded {{ $o->plan_status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $o->plan_status }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-4 lg:col-span-2">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-900 text-sm">Recent audit leads</h2>
            <a href="{{ route('admin.leads.index') }}" class="text-xs text-brand-600 font-medium">View all</a>
        </div>
        <div class="scroll-x -mx-4 px-4">
            <table class="w-full min-w-[500px] text-sm">
                <thead><tr class="text-left text-xs text-slate-500 border-b border-slate-200">
                    <th class="pb-2">Brand</th><th class="pb-2">Email</th><th class="pb-2 text-right">Score</th><th class="pb-2">When</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentLeads as $l)
                        <tr>
                            <td class="py-2"><a href="{{ route('admin.leads.show', $l) }}" class="text-slate-900 hover:underline">{{ $l->brand_name ?: $l->domain }}</a></td>
                            <td class="py-2 text-slate-500 truncate max-w-[180px]">{{ $l->email ?: '—' }}</td>
                            <td class="py-2 text-right tabular-nums">{{ $l->audit_score }}</td>
                            <td class="py-2 text-slate-400 text-xs">{{ $l->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">No leads yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
