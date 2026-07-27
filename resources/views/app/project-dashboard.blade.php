@extends('layouts.app')

@section('title', $project->brand_name)
@section('heading', $project->brand_name)
@section('subheading', $project->domain . ' · ' . ($project->category ?: 'Uncategorised'))

@section('actions')
    <form method="POST" action="{{ route('projects.run', $project) }}">
        @csrf
        <button class="tap px-3 sm:px-4 rounded-lg text-white text-sm font-medium whitespace-nowrap"
                style="background: var(--brand)">
            <span class="hidden sm:inline">Run sweep</span>
            <span class="sm:hidden">Run</span>
        </button>
    </form>
@endsection

@section('content')
@php $navProjects = $projects; @endphp

@if(! $latest)
    <div class="rounded-2xl bg-white border border-slate-200 p-6 text-center">
        <h2 class="font-semibold text-slate-900">No data yet</h2>
        <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
            Run your first sweep to see where AI engines mention {{ $project->brand_name }} —
            and which sources they read instead.
        </p>
        <form method="POST" action="{{ route('projects.run', $project) }}" class="mt-4">
            @csrf
            <button class="tap px-5 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">
                Run first sweep
            </button>
        </form>
    </div>
@else

{{-- ============ Score cards ============ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">AI Visibility Score</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1" style="color: var(--brand)">{{ number_format($latest->aiv, 1) }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">out of 100</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Presence rate</p>
        <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ number_format($latest->presence_rate, 0) }}%</p>
        <p class="text-[11px] text-slate-400 mt-0.5">of answers name you</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Share of voice</p>
        <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ number_format($latest->sov, 0) }}%</p>
        <p class="text-[11px] text-slate-400 mt-0.5">vs all brands named</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Avg position</p>
        <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ $latest->avg_position ? '#'.number_format($latest->avg_position, 1) : '—' }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">when listed</p>
    </div>
</div>

{{-- ============ THE HEADLINE FINDING ============ --}}
<div class="rounded-2xl border-2 p-4 sm:p-5 mb-4"
     style="border-color: {{ $ownedShare < 10 ? '#fca5a5' : '#86efac' }}; background: {{ $ownedShare < 10 ? '#fef2f2' : '#f0fdf4' }}">
    <div class="flex items-start gap-3">
        <div class="shrink-0 h-10 w-10 rounded-xl grid place-items-center {{ $ownedShare < 10 ? 'bg-rose-500' : 'bg-emerald-500' }}">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
            </svg>
        </div>
        <div class="min-w-0">
            <h2 class="font-semibold text-slate-900 text-sm sm:text-base">
                Your own site is {{ number_format($ownedShare, 1) }}% of the citations AI engines read
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                Across {{ number_format($totalCitations) }} cited sources in your category's answers, only
                <strong>{{ number_format($totalCitations * $ownedShare / 100) }}</strong> pointed at
                {{ $project->domain }}. The rest sit on marketplaces, communities and video — surfaces you
                influence but don't own. India benchmark: ~4.1% owned.
            </p>
            <a href="{{ route('citations.index', $project) }}"
               class="inline-flex items-center gap-1 mt-2 text-xs sm:text-sm font-medium" style="color: var(--brand)">
                See every source they read
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-4">

    {{-- ============ Citation source graph ============ --}}
    <section class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-1">Citation source graph</h2>
        <p class="text-xs text-slate-500 mb-3">Where the engines actually get their answers</p>

        @php $maxB = $buckets->max('n') ?: 1; @endphp
        <div class="space-y-2.5">
            @foreach($buckets as $b)
                @php
                    $pct = $totalCitations ? round($b->n / $totalCitations * 100, 1) : 0;
                    $color = \App\Models\Citation::bucketColor($b->surface_bucket);
                @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-medium text-slate-700">
                            {{ \App\Models\Citation::buckets()[$b->surface_bucket] ?? $b->surface_bucket }}
                        </span>
                        <span class="text-slate-500 tabular-nums">{{ $pct }}% · {{ $b->n }}</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bar rounded-full" style="width: {{ max(2, $b->n / $maxB * 100) }}%; background: {{ $color }}"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============ Competitors ============ --}}
    <section class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-1">Who AI names instead</h2>
        <p class="text-xs text-slate-500 mb-3">Same prompts, same runs — zero extra cost</p>

        <div class="space-y-2">
            {{-- The brand itself, highlighted --}}
            <div class="flex items-center gap-3 p-2.5 rounded-xl" style="background: color-mix(in srgb, var(--brand) 8%, white)">
                <div class="h-7 w-7 rounded-lg grid place-items-center text-white text-[10px] font-bold shrink-0" style="background: var(--brand)">
                    {{ strtoupper(substr($project->brand_name, 0, 2)) }}
                </div>
                <span class="text-sm font-medium text-slate-900 truncate flex-1">{{ $project->brand_name }}</span>
                <span class="text-sm font-semibold tabular-nums" style="color: var(--brand)">{{ number_format($latest->sov, 0) }}%</span>
            </div>

            @forelse($competitorMetrics as $c)
                <div class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50">
                    <div class="h-7 w-7 rounded-lg bg-slate-200 grid place-items-center text-[10px] font-bold text-slate-600 shrink-0">
                        {{ strtoupper(substr($c->name, 0, 2)) }}
                    </div>
                    <span class="text-sm text-slate-700 truncate flex-1">{{ $c->name }}</span>
                    <span class="text-sm font-medium text-slate-900 tabular-nums">{{ number_format($c->sov, 0) }}%</span>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-3 text-center">
                    No competitors added.
                    <a href="{{ route('projects.edit', $project) }}" class="underline">Add some</a>
                    to benchmark share of voice.
                </p>
            @endforelse
        </div>
    </section>

    {{-- ============ Per-engine ============ --}}
    <section class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-3">Visibility by engine</h2>
        <div class="space-y-3">
            @foreach($byEngine as $e)
                @php $color = config("geo.engines.{$e->engine}.color", '#64748b'); @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="flex items-center gap-1.5 font-medium text-slate-700">
                            <span class="h-2 w-2 rounded-full" style="background: {{ $color }}"></span>
                            {{ config("geo.engines.{$e->engine}.label", $e->engine) }}
                        </span>
                        <span class="text-slate-500 tabular-nums">AIV {{ number_format($e->aiv, 1) }}</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bar rounded-full" style="width: {{ max(2, $e->aiv) }}%; background: {{ $color }}"></div>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">
                        {{ number_format($e->presence_rate, 0) }}% presence · {{ $e->total_runs }} runs
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============ Top actions ============ --}}
    <section class="rounded-2xl bg-white border border-slate-200 p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-900 text-sm">Top work orders</h2>
            <a href="{{ route('actions.index', $project) }}" class="text-xs font-medium" style="color: var(--brand)">View all</a>
        </div>
        <div class="space-y-2">
            @forelse($openActions as $a)
                <a href="{{ route('actions.index', $project) }}" class="block p-3 rounded-xl border border-slate-200 hover:border-slate-300">
                    <div class="flex items-start gap-2">
                        <span class="text-[10px] px-1.5 py-0.5 rounded font-medium shrink-0 {{ $a->impactColor() }}">
                            {{ strtoupper($a->impact) }}
                        </span>
                        <p class="text-xs text-slate-700 leading-snug">{{ $a->title }}</p>
                    </div>
                </a>
            @empty
                <p class="text-xs text-slate-400 py-3 text-center">No open actions.</p>
            @endforelse
        </div>
    </section>
</div>

{{-- ============ Top cited domains ============ --}}
<section class="rounded-2xl bg-white border border-slate-200 p-4 mt-4">
    <h2 class="font-semibold text-slate-900 text-sm mb-1">The specific pages AI reads</h2>
    <p class="text-xs text-slate-500 mb-3">Ranked by citation frequency. Green = you can influence this in 30 days.</p>

    <div class="scroll-x -mx-4 px-4">
        <table class="w-full min-w-[520px] text-sm">
            <thead>
                <tr class="text-left text-xs text-slate-500 border-b border-slate-200">
                    <th class="pb-2 font-medium">Domain</th>
                    <th class="pb-2 font-medium">Surface</th>
                    <th class="pb-2 font-medium text-right">Citations</th>
                    <th class="pb-2 font-medium text-right">Share</th>
                    <th class="pb-2 font-medium text-center">Actionable</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($topDomains as $d)
                    <tr>
                        <td class="py-2.5 font-medium text-slate-800">{{ $d->domain }}</td>
                        <td class="py-2.5">
                            <span class="text-[11px] px-2 py-0.5 rounded-full text-white"
                                  style="background: {{ \App\Models\Citation::bucketColor($d->surface_bucket) }}">
                                {{ \App\Models\Citation::buckets()[$d->surface_bucket] ?? $d->surface_bucket }}
                            </span>
                        </td>
                        <td class="py-2.5 text-right tabular-nums text-slate-600">{{ $d->n }}</td>
                        <td class="py-2.5 text-right tabular-nums text-slate-600">
                            {{ $totalCitations ? number_format($d->n / $totalCitations * 100, 1) : 0 }}%
                        </td>
                        <td class="py-2.5 text-center">
                            @if($d->is_influenceable)
                                <span class="text-emerald-600 font-semibold text-xs">Yes</span>
                            @else
                                <span class="text-slate-300 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

{{-- ============ Trend ============ --}}
@if($trend->count() > 1)
<section class="rounded-2xl bg-white border border-slate-200 p-4 mt-4">
    <h2 class="font-semibold text-slate-900 text-sm mb-1">AI Visibility trend</h2>
    <p class="text-xs text-slate-500 mb-3">Directional over ≥4 weeks — AI answers are non-deterministic</p>

    @php
        $max = max($trend->max('aiv'), 1);
        $pts = [];
        $n = $trend->count();
        foreach ($trend->values() as $i => $t) {
            $x = $n > 1 ? ($i / ($n - 1)) * 100 : 0;
            $y = 100 - ($t->aiv / $max * 90);
            $pts[] = round($x, 2) . ',' . round($y, 2);
        }
    @endphp

    <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-32 sm:h-40">
        <polyline points="{{ implode(' ', $pts) }}" fill="none" stroke="var(--brand)" stroke-width="1.5"
                  vector-effect="non-scaling-stroke" stroke-linejoin="round"/>
        <polygon points="0,100 {{ implode(' ', $pts) }} 100,100" fill="var(--brand)" opacity="0.08"/>
    </svg>
    <div class="flex justify-between text-[11px] text-slate-400 mt-1">
        <span>{{ $trend->first()->date->format('d M') }}</span>
        <span>{{ $trend->last()->date->format('d M') }}</span>
    </div>
</section>
@endif

<p class="text-[11px] text-slate-400 mt-4 leading-relaxed">
    Methodology: each prompt runs {{ config('geo.samples_per_prompt') }}× per engine and results are averaged.
    AIV = 35% presence + 30% position-weighted SoV + 20% citation share + 15% sentiment.
    <a href="{{ route('methodology') }}" class="underline">Full methodology</a>.
</p>

@endif
@endsection
