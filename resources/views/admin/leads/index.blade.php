@extends('layouts.admin')
@section('title','Leads')
@section('heading','Audit leads')
@section('actions')<a href="{{ route('admin.leads.export') }}" class="tap inline-flex items-center px-4 rounded-lg border border-slate-300 text-sm">Export CSV</a>@endsection

@section('content')
<form class="mb-4 flex gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Search domain or email" class="flex-1 rounded-lg border-slate-300 py-2.5 text-sm">
    <select name="status" class="rounded-lg border-slate-300 py-2.5 text-sm">
        <option value="">All</option>
        @foreach(['new','contacted','converted','lost'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach
    </select>
    <button class="tap px-4 rounded-lg bg-slate-900 text-white text-sm">Go</button>
</form>

<div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
    @forelse($leads as $l)
        <div class="p-3 flex items-center gap-3">
            <div class="min-w-0 flex-1">
                <a href="{{ route('admin.leads.show', $l) }}" class="text-sm font-medium text-slate-900 hover:underline">{{ $l->brand_name ?: $l->domain }}</a>
                <p class="text-xs text-slate-500 truncate">{{ $l->email ?: 'no email' }} · {{ $l->domain }}</p>
            </div>
            <span class="text-sm font-semibold tabular-nums shrink-0">{{ $l->audit_score }}</span>
            <form method="POST" action="{{ route('admin.leads.update', $l) }}" class="shrink-0">@csrf @method('PUT')
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs py-1.5">
                    @foreach(['new','contacted','converted','lost'] as $s)<option value="{{ $s }}" @selected($l->status===$s)>{{ $s }}</option>@endforeach
                </select>
            </form>
        </div>
    @empty
        <p class="p-8 text-center text-sm text-slate-400">No leads yet.</p>
    @endforelse
</div>
<div class="mt-4">{{ $leads->links() }}</div>
@endsection
