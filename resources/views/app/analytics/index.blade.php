@extends('layouts.app')

@section('title', 'AI Revenue')
@section('heading', 'AI revenue')
@section('subheading', 'What your AI visibility actually earned')

@section('actions')
<form method="POST" action="{{ route('analytics.sync', $project) }}">
    @csrf
    <button class="tap px-3 sm:px-4 rounded-lg text-white text-sm font-medium whitespace-nowrap" style="background: var(--brand)">
        <span class="hidden sm:inline">Sync GA4</span><span class="sm:hidden">Sync</span>
    </button>
</form>
@endsection

@section('content')
@php $navProjects = collect([$project]); @endphp

{{-- Range switcher --}}
<div class="scroll-x -mx-4 px-4 mb-4">
    <div class="flex gap-2 w-max">
        @foreach([7 => '7 days', 30 => '30 days', 90 => '90 days'] as $d => $label)
            <a href="{{ route('analytics.index', ['project' => $project, 'days' => $d]) }}"
               class="tap inline-flex items-center px-4 rounded-full text-xs font-medium border {{ $days === $d ? 'text-white border-transparent' : 'bg-white text-slate-600 border-slate-200' }}"
               @if($days === $d) style="background: var(--brand)" @endif>{{ $label }}</a>
        @endforeach
    </div>
</div>

{{-- ============ Headline numbers ============ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">AI sessions</p>
        <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ number_format($totals->sessions) }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">{{ $aiShare }}% of all traffic</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">AI conversions</p>
        <p class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">{{ number_format($totals->conversions) }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">{{ $aiCvr }}% conversion rate</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">AI revenue</p>
        <p class="text-2xl sm:text-3xl font-bold text-emerald-600 mt-1">₹{{ number_format($totals->revenue) }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">attributed to AI referrals</p>
    </div>
    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">CVR vs non-AI</p>
        <p class="text-2xl sm:text-3xl font-bold mt-1 {{ $cvrLift >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
            {{ $cvrLift >= 0 ? '+' : '' }}{{ $cvrLift }}%
        </p>
        <p class="text-[11px] text-slate-400 mt-0.5">{{ $aiCvr }}% vs {{ $nonAiCvr }}%</p>
    </div>
</div>

{{-- ============ THE LOOP: visibility → revenue ============ --}}
<section class="rounded-2xl border-2 p-4 sm:p-5 mb-4"
         style="border-color: #a7f3d0; background: #f0fdf4">
    <div class="flex items-start gap-3">
        <div class="shrink-0 h-10 w-10 rounded-xl bg-emerald-500 grid place-items-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
            </svg>
        </div>
        <div class="min-w-0 flex-1">
            <h2 class="font-semibold text-slate-900 text-sm sm:text-base">Does visibility actually produce revenue?</h2>

            @if($correlation['r'] !== null)
                <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                    Across {{ count($correlation['weeks']) }} weeks, your AI Visibility Score and AI-sourced revenue
                    show a <strong>{{ $correlation['strength'] }}</strong> correlation
                    (r = {{ $correlation['r'] }}).
                    @if($correlation['r'] >= 0.4)
                        Moving the score is moving the money — keep working the citation gaps.
                    @elseif($correlation['r'] >= 0.2)
                        There's a signal here, but it's early. Give it more weeks before drawing conclusions.
                    @else
                        Visibility gains are not converting yet. Check whether the pages AI cites actually
                        sell, not just inform.
                    @endif
                </p>
            @else
                <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                    Not enough paired weeks yet. We need at least four weeks of both visibility and traffic
                    data before reporting a correlation — anything less is noise dressed up as insight.
                </p>
            @endif
        </div>
    </div>

    @if(count($correlation['weeks']) > 0)
        <div class="scroll-x mt-4 -mx-1 px-1">
            <table class="w-full min-w-[420px] text-sm">
                <thead>
                    <tr class="text-left text-xs text-slate-500 border-b border-emerald-200">
                        <th class="pb-2 font-medium">Week</th>
                        <th class="pb-2 font-medium text-right">AIV score</th>
                        <th class="pb-2 font-medium text-right">AI sessions</th>
                        <th class="pb-2 font-medium text-right">AI revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100">
                    @foreach($correlation['weeks'] as $w)
                        <tr>
                            <td class="py-2 text-slate-600">{{ $w['week'] }}</td>
                            <td class="py-2 text-right tabular-nums font-medium">{{ $w['aiv'] }}</td>
                            <td class="py-2 text-right tabular-nums text-slate-600">{{ number_format($w['sessions']) }}</td>
                            <td class="py-2 text-right tabular-nums font-medium text-emerald-700">₹{{ number_format($w['revenue']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<div class="grid lg:grid-cols-2 gap-4">

    {{-- ============ Traffic by engine ============ --}}
    <section class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-1">Which AI sends traffic</h2>
        <p class="text-xs text-slate-500 mb-3">Sessions and revenue by engine</p>

        @php $maxS = $byEngine->max('sessions') ?: 1; @endphp
        <div class="space-y-3">
            @forelse($byEngine as $e)
                @php $color = \App\Services\Analytics\AiSourceMap::color($e->engine); @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="flex items-center gap-1.5 font-medium text-slate-700">
                            <span class="h-2 w-2 rounded-full" style="background: {{ $color }}"></span>
                            {{ \App\Services\Analytics\AiSourceMap::label($e->engine) }}
                        </span>
                        <span class="text-slate-500 tabular-nums">
                            {{ number_format($e->sessions) }} · ₹{{ number_format($e->revenue) }}
                        </span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bar rounded-full" style="width: {{ max(2, $e->sessions / $maxS * 100) }}%; background: {{ $color }}"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-3 text-center">No AI traffic recorded yet. Run a sync.</p>
            @endforelse
        </div>
    </section>

    {{-- ============ Trend ============ --}}
    <section class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-1">AI sessions over time</h2>
        <p class="text-xs text-slate-500 mb-3">Daily referral sessions from AI assistants</p>

        @if($trend->count() > 1)
            @php
                $max = max($trend->max('sessions'), 1);
                $n = $trend->count();
                $pts = [];
                foreach ($trend->values() as $i => $t) {
                    $x = $n > 1 ? ($i / ($n - 1)) * 100 : 0;
                    $y = 100 - ($t->sessions / $max * 90);
                    $pts[] = round($x, 2).','.round($y, 2);
                }
            @endphp
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-32">
                <polyline points="{{ implode(' ', $pts) }}" fill="none" stroke="var(--brand)" stroke-width="1.5"
                          vector-effect="non-scaling-stroke" stroke-linejoin="round"/>
                <polygon points="0,100 {{ implode(' ', $pts) }} 100,100" fill="var(--brand)" opacity="0.08"/>
            </svg>
            <div class="flex justify-between text-[11px] text-slate-400 mt-1">
                <span>{{ $trend->first()->date }}</span>
                <span>{{ $trend->last()->date }}</span>
            </div>
        @else
            <p class="text-xs text-slate-400 py-8 text-center">Not enough data to plot a trend.</p>
        @endif
    </section>
</div>

{{-- ============ Landing pages ============ --}}
<section class="rounded-2xl bg-white border border-slate-200 p-4 mt-4">
    <h2 class="font-semibold text-slate-900 text-sm mb-1">Pages AI sends people to</h2>
    <p class="text-xs text-slate-500 mb-3">These are the pages being cited. If they don't convert, fix them first.</p>

    <div class="scroll-x -mx-4 px-4">
        <table class="w-full min-w-[520px] text-sm">
            <thead>
                <tr class="text-left text-xs text-slate-500 border-b border-slate-200">
                    <th class="pb-2 font-medium">Landing page</th>
                    <th class="pb-2 font-medium text-right">Sessions</th>
                    <th class="pb-2 font-medium text-right">Conversions</th>
                    <th class="pb-2 font-medium text-right">CVR</th>
                    <th class="pb-2 font-medium text-right">Revenue</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($landingPages as $p)
                    <tr>
                        <td class="py-2.5 text-slate-800 truncate max-w-[200px]">{{ $p->path }}</td>
                        <td class="py-2.5 text-right tabular-nums text-slate-600">{{ number_format($p->sessions) }}</td>
                        <td class="py-2.5 text-right tabular-nums text-slate-600">{{ number_format($p->conversions) }}</td>
                        <td class="py-2.5 text-right tabular-nums {{ $p->sessions && ($p->conversions / $p->sessions) >= 0.02 ? 'text-emerald-600 font-medium' : 'text-slate-500' }}">
                            {{ $p->sessions ? number_format($p->conversions / $p->sessions * 100, 1) : 0 }}%
                        </td>
                        <td class="py-2.5 text-right tabular-nums font-medium">₹{{ number_format($p->revenue) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400 text-xs">No landing page data yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

{{-- ============ Dark traffic honesty note ============ --}}
<div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 mt-4">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
        </svg>
        <div>
            <h3 class="text-sm font-semibold text-amber-900">These numbers are a floor, not a ceiling</h3>
            <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                Mobile AI apps frequently strip the referrer header, so a real share of AI-driven visits lands
                in GA4 as "(direct)" and cannot be recovered by any tool. We report only what carries a clean
                referrer. Treat your true AI-driven traffic as somewhat higher than shown here.
            </p>
        </div>
    </div>
</div>

<p class="text-[11px] text-slate-400 mt-4 leading-relaxed">
    Connected to GA4 property {{ $connection->property_id }}.
    {{ $connection->last_synced_at ? 'Last synced '.$connection->last_synced_at->diffForHumans() : 'Never synced.' }}
    @if(! $connection->credentials())
        <span class="text-amber-600">Running in demo mode — attach a service account to pull live data.</span>
    @endif
    <a href="{{ route('analytics.index', $project) }}#settings" class="underline">Manage connection</a>
</p>

<form method="POST" action="{{ route('analytics.destroy', $project) }}" class="mt-3"
      onsubmit="return confirm('Disconnect GA4 and delete imported traffic data?')">
    @csrf @method('DELETE')
    <button class="text-xs text-rose-600 underline">Disconnect GA4</button>
</form>
@endsection
