@extends('layouts.app')

@section('title', 'Connect GA4')
@section('heading', 'Connect Google Analytics')
@section('subheading', 'Close the loop from visibility to revenue')

@section('content')
@php $navProjects = collect([$project]); @endphp

<div class="max-w-2xl space-y-4">

    <div class="rounded-2xl border-2 border-emerald-200 bg-emerald-50 p-4 sm:p-5">
        <h2 class="font-semibold text-slate-900">Why this matters more than any other screen</h2>
        <p class="text-sm text-slate-700 mt-2 leading-relaxed">
            Every AI-visibility tool can tell you your score went up. Almost none can tell you whether it
            earned anything. Connecting GA4 lets us pair your weekly AI Visibility Score against
            AI-referred sessions, conversions and revenue — so when someone asks
            "we improved the score, so what?", there's a number instead of a shrug.
        </p>
    </div>

    <form method="POST" action="{{ route('analytics.store', $project) }}"
          class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">GA4 Property ID *</label>
            <input name="property_id" value="{{ old('property_id') }}" required
                   class="w-full rounded-lg border-slate-300 py-2.5" placeholder="123456789">
            <p class="text-xs text-slate-400 mt-1">
                GA4 → Admin → Property Settings. Numeric only, not the "G-" measurement ID.
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Service account JSON</label>
            <textarea name="service_account_json" rows="6"
                      class="w-full rounded-lg border-slate-300 py-2.5 font-mono text-xs"
                      placeholder='{"type":"service_account","project_id":"...","client_email":"...","private_key":"..."}'>{{ old('service_account_json') }}</textarea>
            <p class="text-xs text-slate-400 mt-1">
                Leave blank to run in <strong>demo mode</strong> with generated traffic, so you can see the
                reports before wiring up real credentials. Stored encrypted at rest.
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Revenue currency</label>
            <select name="currency" class="w-full rounded-lg border-slate-300 py-2.5">
                <option value="INR">INR (₹)</option>
                <option value="USD">USD ($)</option>
            </select>
        </div>

        <button class="tap w-full sm:w-auto px-6 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">
            Connect GA4
        </button>
    </form>

    <details class="rounded-2xl bg-white border border-slate-200 p-4">
        <summary class="font-semibold text-slate-900 text-sm cursor-pointer">How to create the service account</summary>
        <ol class="text-sm text-slate-600 mt-3 space-y-2 list-decimal list-inside leading-relaxed">
            <li>Google Cloud Console → APIs &amp; Services → enable <strong>Google Analytics Data API</strong>.</li>
            <li>IAM &amp; Admin → Service Accounts → Create service account.</li>
            <li>Keys → Add key → JSON. Download it.</li>
            <li>Copy the <code class="bg-slate-100 px-1 rounded">client_email</code> from that file.</li>
            <li>In GA4: Admin → Property Access Management → add that email with <strong>Viewer</strong> access.</li>
            <li>Paste the full JSON above.</li>
        </ol>
        <p class="text-xs text-slate-500 mt-3">
            Viewer access is read-only — we can never modify or delete anything in your analytics.
        </p>
    </details>

    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
        <h3 class="text-sm font-semibold text-slate-900">What we pull</h3>
        <ul class="text-sm text-slate-600 mt-2 space-y-1 list-disc list-inside">
            <li>Sessions, conversions and revenue by <code class="bg-white px-1 rounded text-xs">sessionSource</code></li>
            <li>Landing pages that AI assistants send traffic to</li>
            <li>Nothing personally identifiable, ever</li>
        </ul>
        <p class="text-xs text-slate-500 mt-3 leading-relaxed">
            We classify on raw session source rather than relying on GA4's native "AI Assistant" channel,
            because that channel only recognises some engines (not Claude or Perplexity) and isn't retroactive.
            Ours works backwards through your retention window and covers every major assistant.
        </p>
    </div>
</div>
@endsection
