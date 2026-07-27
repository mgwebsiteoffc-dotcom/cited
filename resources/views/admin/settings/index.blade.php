@extends('layouts.admin')
@section('title', 'Settings')
@section('heading', 'Platform settings')

@section('actions')
<form method="POST" action="{{ route('admin.settings.cache') }}">
    @csrf
    <button class="tap px-3 rounded-lg border border-slate-300 bg-white text-sm">Clear cache</button>
</form>
@endsection

@section('content')

@include('admin.partials.delivery-banner', ['isLive' => $isLive, 'simulationReason' => $simulationReason])

{{-- Group tabs --}}
<div class="scroll-x -mx-4 px-4 mb-4">
    <div class="flex gap-2 w-max">
        @foreach($groups as $key => $g)
            <a href="{{ route('admin.settings.index', ['group' => $key]) }}"
               class="tap inline-flex items-center px-4 rounded-full text-xs font-medium border whitespace-nowrap
                      {{ $activeGroup === $key ? 'bg-brand-600 text-white border-transparent' : 'bg-white text-slate-600 border-slate-200' }}">
                {{ $g['label'] }}
            </a>
        @endforeach
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.update', ['group' => $activeGroup]) }}"
      class="max-w-2xl rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
    @csrf @method('PUT')

    @foreach($fields as $key => $def)
        @php
            $isSecret = $def['secret'] ?? false;
            $current  = $values[$key] ?? ($def['default'] ?? '');
            $hasValue = $isSecret && ! empty($values[$key]);
        @endphp

        <div>
            <div class="flex items-center justify-between mb-1">
                <label class="block text-sm font-medium text-slate-700">{{ $def['label'] }}</label>
                @if($hasValue)
                    <span class="text-[10px] bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded font-medium">SET</span>
                @endif
            </div>

            @if(($def['type'] ?? 'text') === 'select')
                <select name="{{ $key }}" class="w-full rounded-lg border-slate-300 py-2.5">
                    @foreach($def['options'] as $ov => $ol)
                        <option value="{{ $ov }}" @selected((string) $current === (string) $ov)>{{ $ol }}</option>
                    @endforeach
                </select>

            @elseif(($def['type'] ?? '') === 'textarea')
                <textarea name="{{ $key }}" rows="3"
                          class="w-full rounded-lg border-slate-300 py-2.5">{{ $current }}</textarea>

            @elseif($isSecret)
                <div class="flex gap-2">
                    <input type="password" name="{{ $key }}" autocomplete="new-password"
                           class="flex-1 rounded-lg border-slate-300 py-2.5 font-mono text-sm"
                           placeholder="{{ $hasValue ? '•••••••••• leave blank to keep' : 'Not configured' }}">
                    @if($hasValue)
                        <button type="submit" form="clear-{{ $key }}"
                                class="tap px-3 rounded-lg border border-rose-200 text-rose-600 text-xs whitespace-nowrap">
                            Clear
                        </button>
                    @endif
                </div>

            @else
                <input type="{{ $def['type'] ?? 'text' }}" name="{{ $key }}" value="{{ $current }}"
                       placeholder="{{ $def['placeholder'] ?? '' }}"
                       class="w-full rounded-lg border-slate-300 py-2.5">
            @endif

            @if(! empty($def['hint']))
                <p class="text-xs text-slate-400 mt-1">{{ $def['hint'] }}</p>
            @endif
        </div>
    @endforeach

    <button class="tap px-5 rounded-lg bg-brand-600 text-white text-sm font-medium">
        Save {{ $groups[$activeGroup]['label'] }}
    </button>
</form>

{{-- Hidden clear-secret forms (kept outside the main form to avoid nesting) --}}
@foreach($fields as $key => $def)
    @if(($def['secret'] ?? false) && ! empty($values[$key]))
        <form id="clear-{{ $key }}" method="POST" action="{{ route('admin.settings.clearSecret') }}" class="hidden">
            @csrf
            <input type="hidden" name="key" value="{{ $key }}">
        </form>
    @endif
@endforeach

{{-- ---------- Per-group helper panels ---------- --}}

@if($activeGroup === 'mail')
    <form method="POST" action="{{ route('admin.settings.testEmail') }}"
          class="max-w-2xl rounded-2xl bg-slate-50 border border-slate-200 p-4 mt-4">
        @csrf
        <h3 class="font-semibold text-slate-900 text-sm mb-1">Send a test email</h3>
        <p class="text-xs text-slate-500 mb-3">Verifies SMTP credentials end to end.</p>
        <div class="flex gap-2">
            <input name="email" type="email" value="{{ $values['notify_test_recipient'] ?? '' }}"
                   placeholder="you@company.com" class="flex-1 rounded-lg border-slate-300 py-2.5 text-sm">
            <button class="tap px-4 rounded-lg bg-slate-900 text-white text-sm whitespace-nowrap">Send test</button>
        </div>
    </form>
@endif

@if($activeGroup === 'whatsapp')
    <div class="max-w-2xl grid sm:grid-cols-2 gap-3 mt-4">
        <form method="POST" action="{{ route('admin.settings.testWhatsApp') }}"
              class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
            @csrf
            <h3 class="font-semibold text-slate-900 text-sm mb-1">Send a test message</h3>
            <p class="text-xs text-slate-500 mb-3">Delivers the "test" template.</p>
            <input name="phone" value="{{ $values['notify_test_phone'] ?? '' }}" placeholder="+919876543210"
                   class="w-full rounded-lg border-slate-300 py-2.5 text-sm mb-2">
            <button class="tap w-full rounded-lg bg-slate-900 text-white text-sm">Send test</button>
        </form>
        <form method="POST" action="{{ route('admin.settings.verifyWhatsApp') }}"
              class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
            @csrf
            <h3 class="font-semibold text-slate-900 text-sm mb-1">Verify credentials</h3>
            <p class="text-xs text-slate-500 mb-3">Checks the token against the provider without sending anything.</p>
            <button class="tap w-full rounded-lg border border-slate-300 bg-white text-sm">Verify connection</button>
        </form>
    </div>
    <div class="max-w-2xl rounded-2xl bg-amber-50 border border-amber-200 p-4 mt-3">
        <p class="text-xs text-amber-800 leading-relaxed">
            <strong>Meta's 24-hour rule:</strong> outside a 24-hour window since the customer last messaged you,
            WhatsApp only permits pre-approved template messages. Set the approved template name on each
            notification template, otherwise messages to cold contacts will be rejected by Meta.
        </p>
    </div>
@endif

@if($activeGroup === 'ai')
    <div class="max-w-2xl rounded-2xl bg-amber-50 border border-amber-200 p-4 mt-4">
        <h3 class="font-semibold text-amber-900 text-sm">Driver: {{ $values['geo_driver'] ?? 'mock' }}</h3>
        <p class="text-xs text-amber-800 mt-1 leading-relaxed">
            In <strong>mock</strong> mode every sweep is free and uses generated data — correct for development.
            Switching to <strong>live</strong> spends real money on each run: roughly
            prompts × engines × samples API calls per sweep. Check your plan run caps before flipping this.
        </p>
    </div>
@endif

@if($activeGroup === 'payment')
    <div class="max-w-2xl rounded-2xl bg-slate-50 border border-slate-200 p-4 mt-4">
        <h3 class="font-semibold text-slate-900 text-sm mb-1">Webhook endpoint</h3>
        <p class="text-xs text-slate-500 mb-2">Register this in your Razorpay dashboard for events
            <code class="bg-white px-1 rounded">payment.captured</code> and
            <code class="bg-white px-1 rounded">payment.failed</code>:</p>
        <code class="block bg-slate-900 text-slate-100 p-3 rounded-lg text-xs break-all">{{ url('/webhooks/razorpay') }}</code>
        <p class="text-xs text-slate-500 mt-2">
            The webhook is the source of truth — a browser callback can be lost to a closed tab, but the
            webhook still provisions the customer.
        </p>
    </div>
@endif

@if($activeGroup === 'notifications')
    <div class="max-w-2xl rounded-2xl bg-slate-50 border border-slate-200 p-4 mt-4">
        <h3 class="font-semibold text-slate-900 text-sm mb-2">Delivery requires two gates</h3>
        <ul class="text-xs text-slate-600 space-y-1.5">
            <li class="flex items-start gap-2">
                <span class="{{ $environment === 'production' ? 'text-emerald-600' : 'text-rose-500' }}">
                    {{ $environment === 'production' ? '✓' : '✗' }}
                </span>
                <span><code class="bg-white px-1 rounded">APP_ENV=production</code> — currently
                    <strong>{{ $environment }}</strong></span>
            </li>
            <li class="flex items-start gap-2">
                <span class="{{ ($values['notifications_live'] ?? '0') === '1' ? 'text-emerald-600' : 'text-rose-500' }}">
                    {{ ($values['notifications_live'] ?? '0') === '1' ? '✓' : '✗' }}
                </span>
                <span>Delivery mode set to <strong>Live</strong> above</span>
            </li>
        </ul>
        <p class="text-xs text-slate-500 mt-3 leading-relaxed">
            Both must be true before anything leaves the server. Until then every message is rendered,
            logged and viewable under Notifications → Delivery log — so you can verify the exact content a
            customer would receive without any risk of sending it.
        </p>
    </div>
@endif

@endsection
