@extends('layouts.admin')
@section('title', 'Delivery log')
@section('heading', 'Delivery log')
@section('actions')
<form method="POST" action="{{ route('admin.notifications.clearLogs') }}" onsubmit="return confirm('Delete logs older than 30 days?')">
    @csrf
    <button class="tap px-3 rounded-lg border border-slate-300 bg-white text-sm">Prune old</button>
</form>
@endsection

@section('content')
@include('admin.partials.delivery-banner', ['isLive' => $isLive, 'simulationReason' => $simulationReason])

<div class="grid grid-cols-3 gap-3 mb-4">
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Sent</p>
        <p class="text-2xl font-bold text-emerald-600">{{ number_format($counts['sent']) }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Simulated</p>
        <p class="text-2xl font-bold text-amber-600">{{ number_format($counts['simulated']) }}</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Failed</p>
        <p class="text-2xl font-bold text-rose-600">{{ number_format($counts['failed']) }}</p>
    </div>
</div>

<form class="mb-4 flex gap-2 flex-wrap">
    <input name="q" value="{{ request('q') }}" placeholder="Search recipient or subject" class="flex-1 min-w-[160px] rounded-lg border-slate-300 py-2.5 text-sm">
    <select name="channel" class="rounded-lg border-slate-300 py-2.5 text-sm">
        <option value="">All channels</option>
        <option value="email" @selected(request('channel')==='email')>Email</option>
        <option value="whatsapp" @selected(request('channel')==='whatsapp')>WhatsApp</option>
    </select>
    <select name="status" class="rounded-lg border-slate-300 py-2.5 text-sm">
        <option value="">All statuses</option>
        @foreach(['sent','simulated','failed'] as $s)
            <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="tap px-4 rounded-lg bg-slate-900 text-white text-sm">Filter</button>
</form>

<div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
    @forelse($logs as $log)
        <a href="{{ route('admin.notifications.log', $log) }}" class="p-3 flex items-center gap-3 hover:bg-slate-50">
            <span class="shrink-0 h-8 w-8 rounded-lg grid place-items-center {{ $log->channel === 'email' ? 'bg-blue-100' : 'bg-emerald-100' }}">
                @if($log->channel === 'email')
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                @else
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 12c0 4.4-4 8-9 8a9.9 9.9 0 01-4.3-.9L3 20l1.4-3.7A7.9 7.9 0 013 12c0-4.4 4-8 9-8s9 3.6 9 8z"/></svg>
                @endif
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-900 truncate">{{ $log->subject ?: \Illuminate\Support\Str::limit($log->body, 60) }}</p>
                <p class="text-xs text-slate-500 truncate">{{ $log->recipient }} · {{ $log->template_key }}</p>
            </div>
            <div class="text-right shrink-0">
                <span class="text-[10px] px-2 py-0.5 rounded font-medium {{ $log->statusColor() }}">{{ strtoupper($log->status) }}</span>
                <p class="text-[11px] text-slate-400 mt-1">{{ $log->created_at->diffForHumans() }}</p>
            </div>
        </a>
    @empty
        <p class="p-8 text-center text-sm text-slate-400">No notifications yet.</p>
    @endforelse
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
