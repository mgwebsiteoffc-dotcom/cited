<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Visibility Report · {{ $project->brand_name }}</title>
    @vite(['resources/css/app.css'])
    <style>:root { --brand: {{ $org->displayColor() }}; }</style>
</head>
<body class="bg-slate-100 text-slate-800">

<div class="no-print bg-white border-b border-slate-200 sticky top-0 z-10">
    <div class="max-w-4xl mx-auto px-4 h-14 flex items-center gap-3">
        <a href="{{ route('projects.show', $project) }}" class="tap grid place-items-center text-slate-500" aria-label="Back">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <span class="text-sm font-medium flex-1">Client report</span>
        <button onclick="window.print()" class="tap px-4 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">
            Print / PDF
        </button>
    </div>
</div>

<div class="max-w-4xl mx-auto p-4 sm:p-8">
    <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-10">

        {{-- Header --}}
        <header class="flex items-start justify-between gap-4 pb-6 border-b border-slate-200 flex-wrap">
            <div>
                @if($org->brand_logo)
                    <img src="{{ asset('storage/'.$org->brand_logo) }}" alt="" class="h-10 mb-3">
                @endif
                <h1 class="text-2xl font-bold text-slate-900">AI Visibility Report</h1>
                <p class="text-slate-500 mt-1">{{ $project->brand_name }} · {{ $project->domain }}</p>
            </div>
            <div class="text-right text-sm">
                <p class="font-semibold text-slate-900">{{ $org->displayBrand() }}</p>
                <p class="text-slate-500">{{ now()->format('d M Y') }}</p>
            </div>
        </header>

        {{-- Headline --}}
        <section class="py-6 print-break">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500 mb-4">Headline</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">AI Visibility</p>
                    <p class="text-2xl font-bold" style="color: var(--brand)">{{ number_format($latest?->aiv ?? 0, 1) }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Presence</p>
                    <p class="text-2xl font-bold text-slate-900">{{ number_format($latest?->presence_rate ?? 0, 0) }}%</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Share of voice</p>
                    <p class="text-2xl font-bold text-slate-900">{{ number_format($latest?->sov ?? 0, 0) }}%</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Owned citations</p>
                    <p class="text-2xl font-bold text-slate-900">{{ number_format($latest?->citation_share ?? 0, 1) }}%</p>
                </div>
            </div>
        </section>

        {{-- The finding --}}
        <section class="py-6 border-t border-slate-200 print-break">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500 mb-3">The finding</h2>
            <p class="text-slate-700 leading-relaxed">
                Across <strong>{{ number_format($totalCitations) }}</strong> sources cited by AI engines when
                answering buyer questions in this category, only
                <strong>{{ number_format($latest?->citation_share ?? 0, 1) }}%</strong> pointed at
                {{ $project->domain }}. The rest sit on marketplaces, community forums, video and review
                platforms — surfaces the brand can influence but does not own.
            </p>
            <p class="text-slate-700 leading-relaxed mt-3">
                This mirrors the India benchmark: across 226 Indian brands measured over 265 non-branded
                prompts, owned domains accounted for just 4.1% of AI citations. On-site work alone
                therefore targets a small fraction of what the engines actually read.
            </p>
        </section>

        {{-- AI revenue --}}
        @if($aiTraffic && $aiTraffic->sessions > 0)
        <section class="py-6 border-t border-slate-200 print-break">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500 mb-4">AI-attributed revenue (30 days)</h2>
            <div class="grid grid-cols-3 gap-3">
                <div class="rounded-xl bg-emerald-50 p-4">
                    <p class="text-xs text-slate-500">AI sessions</p>
                    <p class="text-2xl font-bold text-slate-900">{{ number_format($aiTraffic->sessions) }}</p>
                </div>
                <div class="rounded-xl bg-emerald-50 p-4">
                    <p class="text-xs text-slate-500">Conversions</p>
                    <p class="text-2xl font-bold text-slate-900">{{ number_format($aiTraffic->conversions) }}</p>
                </div>
                <div class="rounded-xl bg-emerald-50 p-4">
                    <p class="text-xs text-slate-500">Revenue</p>
                    <p class="text-2xl font-bold text-emerald-700">₹{{ number_format($aiTraffic->revenue) }}</p>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                Measured from AI assistant referrals in Google Analytics. Mobile AI apps often strip the
                referrer header, so treat this as a floor rather than the full picture.
            </p>
        </section>
        @endif

        {{-- Sources --}}
        <section class="py-6 border-t border-slate-200 print-break">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500 mb-4">Where AI gets its answers</h2>
            <div class="space-y-2.5">
                @foreach($buckets as $b)
                    @php $pct = $totalCitations ? round($b->n / $totalCitations * 100, 1) : 0; @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium">{{ \App\Models\Citation::buckets()[$b->surface_bucket] ?? $b->surface_bucket }}</span>
                            <span class="tabular-nums text-slate-500">{{ $pct }}%</span>
                        </div>
                        <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ max(2,$pct) }}%; background: {{ \App\Models\Citation::bucketColor($b->surface_bucket) }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Competitors --}}
        @if($competitors->count())
        <section class="py-6 border-t border-slate-200 print-break">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500 mb-4">Competitive position</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs text-slate-500 border-b border-slate-200">
                    <th class="pb-2">Brand</th><th class="pb-2 text-right">Share of voice</th><th class="pb-2 text-right">Presence</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <tr class="font-semibold" style="color: var(--brand)">
                        <td class="py-2.5">{{ $project->brand_name }}</td>
                        <td class="py-2.5 text-right tabular-nums">{{ number_format($latest?->sov ?? 0, 1) }}%</td>
                        <td class="py-2.5 text-right tabular-nums">{{ number_format($latest?->presence_rate ?? 0, 0) }}%</td>
                    </tr>
                    @foreach($competitors as $c)
                        <tr><td class="py-2.5">{{ $c->name }}</td>
                            <td class="py-2.5 text-right tabular-nums">{{ number_format($c->sov, 1) }}%</td>
                            <td class="py-2.5 text-right tabular-nums">{{ number_format($c->presence_rate, 0) }}%</td></tr>
                    @endforeach
                </tbody>
            </table>
        </section>
        @endif

        {{-- Top domains --}}
        <section class="py-6 border-t border-slate-200 print-break">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500 mb-4">The specific pages AI reads</h2>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-xs text-slate-500 border-b border-slate-200">
                    <th class="pb-2">Domain</th><th class="pb-2">Surface</th><th class="pb-2 text-right">Citations</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($topDomains as $d)
                        <tr><td class="py-2">{{ $d->domain }}</td>
                            <td class="py-2 text-slate-500">{{ \App\Models\Citation::buckets()[$d->surface_bucket] ?? $d->surface_bucket }}</td>
                            <td class="py-2 text-right tabular-nums">{{ $d->n }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        {{-- Recommendations --}}
        @if($actions->count())
        <section class="py-6 border-t border-slate-200">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500 mb-4">Recommended actions</h2>
            <ol class="space-y-3">
                @foreach($actions as $i => $a)
                    <li class="flex gap-3 print-break">
                        <span class="shrink-0 h-6 w-6 rounded-full text-white text-xs grid place-items-center font-semibold" style="background: var(--brand)">{{ $i + 1 }}</span>
                        <div>
                            <p class="font-medium text-slate-900 text-sm">{{ $a->title }}</p>
                            <p class="text-sm text-slate-600 mt-0.5 leading-relaxed">{{ \Illuminate\Support\Str::limit($a->description, 220) }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ ucfirst($a->impact) }} impact · {{ ucfirst($a->effort) }} effort</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>
        @endif

        <footer class="pt-6 border-t border-slate-200 text-xs text-slate-400 leading-relaxed">
            Methodology: each prompt is executed {{ config('geo.samples_per_prompt') }}× per engine and averaged.
            AI Visibility Score = 35% presence rate + 30% position-weighted share of voice + 20% citation share
            + 15% sentiment index. AI answers are non-deterministic; treat movements under 4 weeks as directional.
            Prepared by {{ $org->displayBrand() }}.
        </footer>
    </div>
</div>
</body>
</html>
