@extends('layouts.site')
@section('title', 'Your AI visibility audit')

@section('body')
<section class="px-4 py-10 sm:py-14">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-8">
            <p class="text-sm text-slate-500">AI Visibility audit for</p>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $brand }}</h1>
            <p class="text-sm text-slate-400">{{ $domain }}</p>
        </div>

        <div class="rounded-2xl border-2 p-6 text-center mb-4"
             style="border-color: {{ $score < 30 ? '#fca5a5' : ($score < 60 ? '#fcd34d' : '#86efac') }};
                    background: {{ $score < 30 ? '#fef2f2' : ($score < 60 ? '#fffbeb' : '#f0fdf4') }}">
            <p class="text-xs uppercase tracking-wide text-slate-500 font-medium">Visibility score</p>
            <p class="text-5xl font-bold text-slate-900 mt-2">{{ $score }}<span class="text-2xl text-slate-400">/100</span></p>
            <p class="text-sm text-slate-600 mt-3">
                Your brand appeared in <strong>{{ $presence }}%</strong> of {{ $totalRuns }} AI answers we tested.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 gap-3 mb-4">
            <div class="rounded-2xl bg-white border border-slate-200 p-5">
                <p class="text-xs text-slate-500">Owned-domain citations</p>
                <p class="text-3xl font-bold text-slate-900 mt-1">{{ $ownedShare }}%</p>
                <p class="text-xs text-slate-500 mt-2">
                    Of {{ $totalCitations }} sources AI read, this share came from your own site.
                    India benchmark: 4.1%.
                </p>
            </div>
            <div class="rounded-2xl bg-white border border-slate-200 p-5">
                <p class="text-xs text-slate-500 mb-2">Who AI names instead</p>
                @forelse($topCompetitors as $name => $count)
                    <div class="flex justify-between text-sm py-1">
                        <span class="text-slate-700 truncate">{{ $name }}</span>
                        <span class="text-slate-400 tabular-nums">{{ $count }}×</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No competitors detected.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 mb-4">
            <h2 class="font-semibold text-slate-900 text-sm mb-3">Where AI got its answers</h2>
            @php $maxB = max($bucketCounts ?: [1]); @endphp
            <div class="space-y-2.5 {{ $gated ? 'blur-sm select-none' : '' }}">
                @foreach($bucketCounts as $b => $n)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="font-medium text-slate-700">{{ \App\Models\Citation::buckets()[$b] ?? $b }}</span>
                            <span class="text-slate-500">{{ round($n / max(1,$totalCitations) * 100) }}%</span>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ max(3, $n / $maxB * 100) }}%; background: {{ \App\Models\Citation::bucketColor($b) }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($gated)
                <div class="mt-4 text-center">
                    <p class="text-sm text-slate-600 mb-3">Enter your email to unlock the full source breakdown.</p>
                    <a href="{{ route('audit') }}" class="tap inline-flex items-center px-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Unlock full report</a>
                </div>
            @endif
        </div>

        <div class="rounded-2xl bg-slate-900 p-6 text-center">
            <h2 class="text-lg font-bold text-white">This is a 4-prompt sample</h2>
            <p class="text-slate-300 text-sm mt-2">
                A full account tracks 25–300 prompts across four engines, names the exact URLs driving your
                category's answers, and gives your team the work order to fix each one.
            </p>
            <a href="{{ route('register') }}" class="tap inline-flex items-center px-6 mt-5 rounded-xl bg-white text-slate-900 font-medium">
                Start free trial
            </a>
        </div>

        <p class="text-xs text-slate-400 text-center mt-6">
            Sample audits run on a demo engine for speed. Paid accounts query live AI engines.
            <a href="{{ route('methodology') }}" class="underline">Methodology</a>
        </p>
    </div>
</section>
@endsection
