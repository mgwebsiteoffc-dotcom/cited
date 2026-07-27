@extends('layouts.admin')
@section('title', $organization->name)
@section('heading', $organization->name)

@section('content')
<div class="grid lg:grid-cols-2 gap-4">
    <form method="POST" action="{{ route('admin.organizations.update', $organization) }}" class="rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
        @csrf @method('PUT')
        <h2 class="font-semibold text-slate-900 text-sm">Subscription</h2>
        <div><label class="block text-sm text-slate-700 mb-1">Plan</label>
            <select name="plan_id" class="w-full rounded-lg border-slate-300 py-2.5">
                <option value="">None</option>
                @foreach(\App\Models\Plan::orderBy('sort_order')->get() as $p)
                    <option value="{{ $p->id }}" @selected($organization->plan_id === $p->id)>{{ $p->name }}</option>
                @endforeach
            </select></div>
        <div><label class="block text-sm text-slate-700 mb-1">Status</label>
            <select name="plan_status" class="w-full rounded-lg border-slate-300 py-2.5">
                @foreach(['trialing','active','past_due','cancelled'] as $s)
                    <option value="{{ $s }}" @selected($organization->plan_status===$s)>{{ $s }}</option>
                @endforeach
            </select></div>
        <div><label class="block text-sm text-slate-700 mb-1">Expires at</label>
            <input type="date" name="plan_expires_at" value="{{ $organization->plan_expires_at?->format('Y-m-d') }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
        <div><label class="block text-sm text-slate-700 mb-1">Runs used this month</label>
            <input type="number" name="runs_used_this_month" value="{{ $organization->runs_used_this_month }}" class="w-full rounded-lg border-slate-300 py-2.5">
            <p class="text-[11px] text-slate-400 mt-1">Reset to 0 to grant more runs.</p></div>
        <button class="tap px-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Save</button>
    </form>

    <div class="space-y-4">
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <h2 class="font-semibold text-slate-900 text-sm mb-3">Users ({{ $organization->users->count() }})</h2>
            @foreach($organization->users as $u)
                <div class="flex items-center gap-2 py-1.5 text-sm">
                    <span class="flex-1 truncate">{{ $u->name }}</span>
                    <span class="text-xs text-slate-400">{{ $u->role }}</span>
                </div>
            @endforeach
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <h2 class="font-semibold text-slate-900 text-sm mb-3">Brands ({{ $organization->projects->count() }})</h2>
            @foreach($organization->projects as $p)
                <div class="flex items-center gap-2 py-1.5 text-sm">
                    <span class="flex-1 truncate">{{ $p->brand_name }}</span>
                    <span class="text-xs font-semibold text-brand-600">{{ number_format($p->latest_aiv, 1) }}</span>
                </div>
            @endforeach
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <h2 class="font-semibold text-slate-900 text-sm mb-3">Invoices</h2>
            @foreach($organization->invoices as $i)
                <div class="flex items-center gap-2 py-1.5 text-sm">
                    <span class="flex-1 truncate">{{ $i->invoice_no }}</span>
                    <span class="tabular-nums">₹{{ number_format($i->total_inr) }}</span>
                    <span class="text-[10px] px-1.5 rounded {{ $i->status==='paid'?'bg-emerald-100 text-emerald-700':'bg-amber-100 text-amber-700' }}">{{ $i->status }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
