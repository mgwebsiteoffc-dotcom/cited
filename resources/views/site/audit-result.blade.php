@extends('layouts.site')
@section('title', 'AI Visibility Audit Results for ' . $brand)

@section('body')
<section class="px-4 py-12 sm:py-16">
    <div class="max-w-2xl mx-auto">
        {{-- Header --}}
        <div class="text-center mb-10">
            <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">Audit Results</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $brand }}</h1>
            <p class="text-sm text-slate-400 mt-1">{{ $domain }}</p>
        </div>

        {{-- Score Card --}}
        <div class="rounded-2xl border-2 p-8 text-center mb-6"
             style="border-color: {{ $score < 30 ? '#fca5a5' : ($score < 60 ? '#fcd34d' : '#86efac') }};
                    background: {{ $score < 30 ? '#fef2f2' : ($score < 60 ? '#fffbeb' : '#f0fdf4') }}">
            <p class="text-xs uppercase tracking-widest text-slate-500 font-semibold">Visibility Score</p>
            <p class="text-6xl font-bold text-slate-900 mt-3">{{ $score }}<span class="text-3xl text-slate-400">/100</span></p>
            <p class="text-sm text-slate-600 mt-4 max-w-md mx-auto">
                Your brand appeared in <strong>{{ $presence }}%</strong> of {{ $totalRuns }} AI answers we tested.
                @if($score < 30)
                    <span class="text-rose-600 font-medium">Significant visibility gap detected.</span>
                @elseif($score < 60)
                    <span class="text-amber-600 font-medium">Moderate visibility — room for improvement.</span>
                @else
                    <span class="text-emerald-600 font-medium">Strong presence — keep optimizing.</span>
                @endif
            </p>
        </div>

        {{-- Metrics --}}
        <div class="grid sm:grid-cols-2 gap-4 mb-6">
            <div class="rounded-2xl bg-white border border-slate-200 p-6">
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Owned-domain citations</p>
                <p class="text-4xl font-bold text-slate-900 mt-2">{{ $ownedShare }}<span class="text-xl text-slate-400">%</span></p>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Of {{ $totalCitations }} sources AI read, this share came from your own site.
                    Industry benchmark: 4.1%.
                </p>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-6">
                <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mb-3">Who AI names instead</p>
                @forelse($topCompetitors as $name => $count)
                    <div class="flex justify-between text-sm py-1.5 border-b border-slate-50 last:border-0">
                        <span class="text-slate-700 font-medium truncate">{{ $name }}</span>
                        <span class="text-slate-400 tabular-nums font-mono">{{ $count }}×</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No competitors detected.</p>
                @endforelse
            </div>
        </div>

        {{-- Source Breakdown --}}
        <div class="rounded-2xl bg-white border border-slate-200 p-6 mb-6">
            <h2 class="font-semibold text-slate-900 mb-4">Where AI got its answers</h2>
            @php $maxB = max($bucketCounts ?: [1]); @endphp
            <div class="space-y-3 {{ $gated ? 'blur-sm select-none' : '' }}">
                @foreach($bucketCounts as $b => $n)
                    <div>
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="font-semibold text-slate-700">{{ \App\Models\Citation::buckets()[$b] ?? $b }}</span>
                            <span class="text-slate-500 tabular-nums">{{ round($n / max(1,$totalCitations) * 100) }}%</span>
                        </div>
                        <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ max(3, $n / $maxB * 100) }}%; background: {{ \App\Models\Citation::bucketColor($b) }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($gated)
                <div class="mt-6 text-center">
                    <p class="text-sm text-slate-600 mb-3">Enter your email to unlock the full source breakdown.</p>
                    <a href="{{ route('audit') }}" class="tap inline-flex items-center px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition-colors">Unlock full report</a>
                </div>
            @endif
        </div>

        {{-- Upsell --}}
        <div class="rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 p-8 text-center">
            <h2 class="text-xl font-bold text-white">This is a 4-prompt sample</h2>
            <p class="text-slate-300 text-sm mt-2 max-w-lg mx-auto leading-relaxed">
                A full account tracks 25–300 prompts across four engines, names the exact URLs driving your
                category's answers, and gives your team the work order to fix each one.
            </p>
            <a href="{{ route('register') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 mt-6 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">
                Start free trial
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        <p class="text-xs text-slate-400 text-center mt-6">
            Sample audits run on a demo engine for speed. Paid accounts query live AI engines.
            <a href="{{ route('methodology') }}" class="underline hover:text-slate-600 transition-colors">Methodology</a>
        </p>
    </div>
</section>
@endsection
