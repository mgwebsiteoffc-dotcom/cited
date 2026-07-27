@extends('layouts.admin')
@section('title', 'Notification')
@section('heading', 'Notification detail')

@section('content')
<div class="max-w-2xl space-y-4">
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div><p class="text-xs text-slate-500">Channel</p><p class="font-medium">{{ ucfirst($log->channel) }}</p></div>
            <div><p class="text-xs text-slate-500">Status</p>
                <span class="text-[10px] px-2 py-0.5 rounded font-medium {{ $log->statusColor() }}">{{ strtoupper($log->status) }}</span>
            </div>
            <div><p class="text-xs text-slate-500">Recipient</p><p class="font-medium break-all">{{ $log->recipient }}</p></div>
            <div><p class="text-xs text-slate-500">Name</p><p>{{ $log->recipient_name ?: '—' }}</p></div>
            <div><p class="text-xs text-slate-500">Template</p><p><code class="text-xs bg-slate-100 px-1 rounded">{{ $log->template_key }}</code></p></div>
            <div><p class="text-xs text-slate-500">Environment</p><p>{{ $log->environment }}</p></div>
            <div><p class="text-xs text-slate-500">Provider</p><p>{{ $log->provider ?: '—' }}</p></div>
            <div><p class="text-xs text-slate-500">Created</p><p>{{ $log->created_at->format('d M Y H:i') }}</p></div>
        </div>

        @if($log->error)
            <div class="mt-3 rounded-xl bg-amber-50 border border-amber-200 p-3">
                <p class="text-xs font-medium text-amber-900 mb-1">
                    {{ $log->status === 'simulated' ? 'Why this was not sent' : 'Error' }}
                </p>
                <p class="text-xs text-amber-800 leading-relaxed">{{ $log->error }}</p>
            </div>
        @endif
    </div>

    @if($log->subject)
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <p class="text-xs text-slate-500 mb-1">Subject</p>
            <p class="font-medium text-slate-900">{{ $log->subject }}</p>
        </div>
    @endif

    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
            <p class="text-[11px] uppercase tracking-wide text-slate-400 font-medium">Content as rendered</p>
        </div>
        @if($log->channel === 'email')
            <div class="p-4 text-sm">{!! $log->body !!}</div>
        @else
            <div class="p-4" style="background:#e5ddd5;">
                <div class="max-w-xs rounded-xl rounded-tl-sm p-3 shadow-sm" style="background:#fff;">
                    <pre class="text-sm text-slate-800 whitespace-pre-wrap font-sans leading-relaxed">{{ $log->body }}</pre>
                </div>
            </div>
        @endif
    </div>

    <a href="{{ route('admin.notifications.logs') }}" class="text-sm text-brand-600 underline">Back to log</a>
</div>
@endsection
