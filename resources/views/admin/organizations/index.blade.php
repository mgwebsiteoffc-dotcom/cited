@extends('layouts.admin')
@section('title','Workspaces')
@section('heading','Workspaces')

@section('content')
<form class="mb-4 flex gap-2">
    <input name="q" value="{{ $q }}" placeholder="Search workspace" class="flex-1 rounded-lg border-slate-300 py-2.5 text-sm">
    <select name="status" class="rounded-lg border-slate-300 py-2.5 text-sm">
        <option value="">All</option>
        @foreach(['trialing','active','past_due','cancelled'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach
    </select>
    <button class="tap px-4 rounded-lg bg-slate-900 text-white text-sm">Go</button>
</form>

<div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
    @foreach($orgs as $o)
        <a href="{{ route('admin.organizations.show', $o) }}" class="p-3 flex items-center gap-3 hover:bg-slate-50">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-900 truncate">{{ $o->name }}</p>
                <p class="text-xs text-slate-500">{{ $o->users_count }} users · {{ $o->projects_count }} brands · {{ $o->plan?->name ?? 'no plan' }}</p>
            </div>
            <div class="text-right shrink-0">
                <span class="text-[10px] px-2 py-0.5 rounded {{ $o->plan_status==='active'?'bg-emerald-100 text-emerald-700':'bg-amber-100 text-amber-700' }}">{{ $o->plan_status }}</span>
                <p class="text-[11px] text-slate-400 mt-1">{{ number_format($o->runs_used_this_month) }} runs</p>
            </div>
        </a>
    @endforeach
</div>
<div class="mt-4">{{ $orgs->links() }}</div>
@endsection
