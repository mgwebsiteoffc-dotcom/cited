@extends('layouts.admin')
@section('title', 'Notifications')
@section('heading', 'Notification templates')
@section('actions')
<a href="{{ route('admin.notifications.logs') }}" class="tap inline-flex items-center px-4 rounded-lg border border-slate-300 bg-white text-sm">Delivery log</a>
@endsection

@section('content')
@include('admin.partials.delivery-banner', ['isLive' => $isLive, 'simulationReason' => $simulationReason])

<div class="grid sm:grid-cols-2 gap-3">
    @foreach($templates as $t)
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <h3 class="font-semibold text-slate-900 text-sm">{{ $t->name }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $t->description }}</p>
                </div>
                <code class="text-[10px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded shrink-0">{{ $t->key }}</code>
            </div>

            <div class="flex items-center gap-2 mt-3 flex-wrap">
                <span class="text-[10px] px-2 py-0.5 rounded {{ $t->email_enabled ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-400' }}">
                    Email {{ $t->email_enabled ? 'on' : 'off' }}
                </span>
                <span class="text-[10px] px-2 py-0.5 rounded {{ $t->whatsapp_enabled ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                    WhatsApp {{ $t->whatsapp_enabled ? 'on' : 'off' }}
                </span>
                @if($t->whatsapp_template_name)
                    <span class="text-[10px] px-2 py-0.5 rounded bg-purple-100 text-purple-700">Meta template</span>
                @endif
            </div>

            <div class="flex gap-2 mt-4">
                <a href="{{ route('admin.notifications.edit', $t) }}"
                   class="tap flex-1 inline-flex items-center justify-center rounded-lg bg-brand-600 text-white text-sm font-medium">Edit</a>
                <a href="{{ route('admin.notifications.preview', $t) }}" target="_blank"
                   class="tap px-3 inline-flex items-center rounded-lg border border-slate-300 text-sm">Preview</a>
                <form method="POST" action="{{ route('admin.notifications.test', $t) }}">
                    @csrf
                    <button class="tap px-3 rounded-lg border border-slate-300 text-sm">Test</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
