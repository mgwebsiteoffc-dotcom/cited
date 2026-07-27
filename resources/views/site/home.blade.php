@extends('layouts.site')
@section('title', 'Track What AI Says About Your Brand — AI Visibility Platform')
@section('meta_description', 'See which sources ChatGPT, Gemini, Perplexity & Google AI actually read when answering questions about your category. Get a free AI visibility audit in 60 seconds.')
@section('meta_keywords', 'AI visibility, AI brand monitoring, ChatGPT citations, AI search optimization, GEO platform, AI SEO tool, brand visibility AI, Perplexity brand tracking')

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        {
            "@@type": "Question",
            "name": "What is AI visibility?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "AI visibility measures how often and how prominently your brand appears when AI assistants like ChatGPT, Gemini, and Perplexity answer questions about your product category. It tracks which sources AI reads and whether your brand is cited from your own domain or third-party platforms."
            }
        },
        {
            "@@type": "Question",
            "name": "How does the free audit work?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Enter your brand name, website, and product category. We run real buyer-intent prompts across ChatGPT, Perplexity, and Gemini, then show you your visibility score, owned-domain citation share, and which competitors AI names instead of you. Results appear in about 60 seconds."
            }
        },
        {
            "@@type": "Question",
            "name": "Which AI engines do you track?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "We track ChatGPT (OpenAI Responses API with web search), Perplexity (API), Gemini (with Google Search grounding), and Google AI Overviews (via SERP provider). We query these programmatically, not by scraping consumer interfaces."
            }
        },
        {
            "@@type": "Question",
            "name": "How is this different from traditional SEO?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Traditional SEO optimizes for search engine rankings. AI visibility (GEO — Generative Engine Optimization) optimizes for inclusion in AI-generated answers. AI engines read different sources than Google's crawler, cite URLs differently, and weight brand mentions through their own logic. Your SEO rank and AI visibility can diverge significantly."
            }
        }
    ]
}
</script>
@endsection

@section('body')

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden">
    {{-- Background gradient --}}
    <div class="absolute inset-0 bg-gradient-to-b from-slate-50 via-white to-white"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] bg-brand-600/[0.03] rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-16 pb-20 sm:pt-24 sm:pb-28">
        <div class="max-w-4xl mx-auto text-center">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-50 border border-brand-200/60 mb-8">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                </span>
                <span class="text-xs font-semibold text-brand-700 tracking-wide uppercase">Generative Engine Optimization</span>
            </div>

            {{-- Headline --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 leading-[1.1] tracking-tight">
                AI cites your category<br class="hidden sm:block"> from everywhere
                <span class="relative">
                    except your website
                    <svg class="absolute -bottom-1 left-0 w-full h-3 text-brand-400/40" viewBox="0 0 300 12" fill="none">
                        <path d="M2 8c50-6 100-6 148-2s100 4 148-2" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            {{-- Subheadline --}}
            <p class="text-lg sm:text-xl text-slate-500 mt-6 max-w-2xl mx-auto leading-relaxed">
                ChatGPT, Gemini and Perplexity answer buyer questions about your category every day.
                <strong class="text-slate-700">96% of those citations land on someone else's content.</strong>
                We show you exactly where — and give your team the work order to fix it.
            </p>

            {{-- CTAs --}}
            <div class="flex flex-col sm:flex-row gap-3 justify-center mt-10">
                <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/20">
                    Run a free audit
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('pricing') }}" class="tap inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl border border-slate-200 bg-white font-semibold text-sm text-slate-700 hover:border-slate-300 hover:bg-slate-50 transition-all">
                    See pricing
                </a>
            </div>

            <p class="text-xs text-slate-400 mt-4 flex items-center justify-center gap-4">
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    No credit card
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    Results in 60 seconds
                </span>
                <span class="flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    4 engines tracked
                </span>
            </p>
        </div>

        {{-- Browser Mockup --}}
        <div class="mt-16 max-w-4xl mx-auto">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-200/60 overflow-hidden">
                <div class="bg-slate-100 px-4 py-3 flex items-center gap-2 border-b border-slate-200">
                    <div class="flex gap-1.5">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                    </div>
                    <div class="flex-1 mx-4">
                        <div class="bg-white rounded-lg px-3 py-1.5 text-xs text-slate-400 flex items-center gap-2 max-w-md mx-auto">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            app.getcited.io/dashboard
                        </div>
                    </div>
                </div>
                <div class="p-6 sm:p-8">
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs text-slate-500 font-medium">Visibility Score</p>
                            <p class="text-3xl font-bold text-slate-900 mt-1">73<span class="text-base text-slate-400">/100</span></p>
                            <div class="flex items-center gap-1 mt-2">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                <span class="text-xs text-emerald-600 font-medium">+12 pts this month</span>
                            </div>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs text-slate-500 font-medium">AI Presence</p>
                            <p class="text-3xl font-bold text-slate-900 mt-1">68<span class="text-base text-slate-400">%</span></p>
                            <p class="text-xs text-slate-500 mt-2">Brand appeared in 68 of 100 AI answers</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs text-slate-500 font-medium">Citation Share</p>
                            <p class="text-3xl font-bold text-slate-900 mt-1">31<span class="text-base text-slate-400">%</span></p>
                            <p class="text-xs text-slate-500 mt-2">Citations from your own domain</p>
                        </div>
                    </div>
                    <div class="mt-6 rounded-xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-medium text-slate-700 mb-3">Citation Sources</p>
                        <div class="space-y-2">
                            @foreach(['Marketplace' => 38, 'Community' => 24, 'Editorial' => 18, 'Owned' => 31, 'Video' => 15] as $label => $pct)
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-slate-600 w-20 shrink-0">{{ $label }}</span>
                                <div class="flex-1 h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $label === 'Owned' ? 'bg-brand-500' : 'bg-slate-400' }}" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500 w-8 text-right">{{ $pct }}%</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ SOCIAL PROOF BAR ============ --}}
<section class="border-y border-slate-100 bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
        <p class="text-center text-xs font-semibold text-slate-400 uppercase tracking-widest mb-8">Trusted by brands and agencies worldwide</p>
        <div class="flex flex-wrap justify-center items-center gap-8 sm:gap-12 opacity-40">
            @foreach(['D2C Brands', 'Agencies', 'Enterprises', 'E-commerce', 'SaaS', 'Media'] as $logo)
                <div class="text-slate-500 font-bold text-sm tracking-wide uppercase">{{ $logo }}</div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ STATS ============ --}}
<section class="py-20 sm:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">The AI search landscape<br class="hidden sm:block"> is shifting beneath you</h2>
            <p class="text-lg text-slate-500 mt-4 leading-relaxed">Research across hundreds of brands reveals how AI engines decide what to cite — and why most brands are invisible.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['stat' => '4.1%', 'label' => 'of AI citations point at the brand\'s own domain', 'detail' => '226 Indian brands, 5 engines, 265 prompts', 'color' => 'text-rose-600'],
                ['stat' => '96%', 'label' => 'of citations land on third-party platforms', 'detail' => 'Amazon, Nykaa, Reddit, YouTube own the conversation', 'color' => 'text-amber-600'],
                ['stat' => '0.737', 'label' => 'correlation: YouTube presence → AI visibility', 'detail' => 'Stronger than backlinks (0.218) — Ahrefs, 75K brands', 'color' => 'text-brand-600'],
                ['stat' => '~40%', 'label' => 'of AI answers cite Reddit somewhere', 'detail' => 'The single most-cited source across every major engine', 'color' => 'text-emerald-600'],
            ] as $s)
                <div class="group rounded-2xl border border-slate-200 bg-white p-6 hover:border-brand-200 hover:shadow-lg hover:shadow-brand-50 transition-all">
                    <p class="text-4xl sm:text-5xl font-bold {{ $s['color'] }}">{{ $s['stat'] }}</p>
                    <p class="text-sm font-semibold text-slate-900 mt-3 leading-snug">{{ $s['label'] }}</p>
                    <p class="text-xs text-slate-400 mt-2">{{ $s['detail'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ HOW IT WORKS ============ --}}
<section class="py-20 sm:py-28 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-xs font-semibold text-brand-400 uppercase tracking-widest mb-3">How it works</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Three steps to<br class="hidden sm:block"> AI visibility</h2>
            <p class="text-lg text-slate-400 mt-4">From invisible to cited. Here's the framework that actually moves the needle.</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            @foreach([
                ['n' => '01', 'title' => 'Measure', 'desc' => 'We run your category\'s real buyer prompts across ChatGPT, Perplexity, Gemini and Google AI Overviews. Every prompt runs twice per engine because AI answers are non-deterministic. Results are scored using a published, fixed-weight formula.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'],
                ['n' => '02', 'title' => 'Diagnose', 'desc' => 'Every cited URL is classified into buckets: owned, marketplace, community, video, review, editorial, directory. You see the exact pages driving your category\'s answers, ranked by frequency. Competitor citations are tracked from the same runs.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>'],
                ['n' => '03', 'title' => 'Fix', 'desc' => 'Each gap becomes a ranked work order with a copy-paste asset — the listing rewrite, the Reddit angle, the YouTube brief. Execute the work, re-run the prompts, and watch your citation share move. Rinse and repeat monthly.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>'],
            ] as $step)
                <div class="relative rounded-2xl bg-slate-900 border border-slate-800 p-8 hover:border-brand-500/30 transition-colors group">
                    <div class="flex items-center gap-4 mb-5">
                        <div class="h-12 w-12 rounded-xl bg-brand-600/10 border border-brand-500/20 grid place-items-center">
                            <svg class="w-6 h-6 text-brand-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $step['icon'] !!}</svg>
                        </div>
                        <span class="text-xs font-bold text-brand-400 tracking-widest uppercase">Step {{ $step['n'] }}</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">{{ $step['title'] }}</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FEATURES ============ --}}
<section class="py-20 sm:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">Platform</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">Everything you need to own<br class="hidden sm:block"> the AI conversation</h2>
            <p class="text-lg text-slate-500 mt-4">Built for brands and agencies managing multiple products, markets, and competitors.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['title' => 'Multi-Engine Tracking', 'desc' => 'Run prompts across ChatGPT, Perplexity, Gemini and Google AI Overviews. See which engines cite you and which don\'t.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>'],
                ['title' => 'Citation Source Graph', 'desc' => 'Every URL AI reads is classified: owned, marketplace, community, video, editorial. See exactly where your category\'s answers come from.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>'],
                ['title' => 'Action Center', 'desc' => 'Ranked work orders with copy-paste assets. Each action targets a specific citation gap — the marketplace listing, the Reddit angle, the YouTube brief.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
                ['title' => 'Competitor Intelligence', 'desc' => 'Track competitors from the same prompts. See who AI names instead of you, how often, and from which sources.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'],
                ['title' => 'GA4 Revenue Attribution', 'desc' => 'Connect Google Analytics 4 to see traffic and revenue from AI-referred visitors. Track the business impact of improved AI visibility.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>'],
                ['title' => 'White-Label Reports', 'desc' => 'Generate client-ready PDF reports with your branding. Perfect for agencies presenting AI visibility audits to clients.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ] as $f)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 hover:border-brand-200 hover:shadow-lg hover:shadow-brand-50 transition-all group">
                    <div class="h-11 w-11 rounded-xl bg-brand-50 border border-brand-100 grid place-items-center mb-4 group-hover:bg-brand-100 transition-colors">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $f['icon'] !!}</svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 text-base">{{ $f['title'] }}</h3>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ COMPARISON ============ --}}
<section class="py-20 sm:py-28 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">Why {{ config('app.name') }}</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">Traditional SEO tools<br class="hidden sm:block"> miss the AI layer entirely</h2>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                {{-- Header --}}
                <div class="grid grid-cols-3 bg-slate-900 text-white">
                    <div class="p-4 sm:p-5 text-sm font-semibold">Capability</div>
                    <div class="p-4 sm:p-5 text-sm font-semibold text-center border-x border-slate-700">Traditional SEO</div>
                    <div class="p-4 sm:p-5 text-sm font-semibold text-center">{{ config('app.name') }}</div>
                </div>
                {{-- Rows --}}
                @php
                    $rows = [
                        ['Tracks AI engine answers', false, true],
                        ['Citation source classification', false, true],
                        ['AI presence scoring', false, true],
                        ['Multi-engine comparison', false, true],
                        ['Actionable work orders', false, true],
                        ['Competitor AI tracking', false, true],
                        ['Traditional keyword rankings', true, true],
                        ['Backlink analysis', true, false],
                        ['Technical site audits', true, false],
                    ];
                @endphp
                @foreach($rows as $i => [$label, $seo, $cited])
                    <div class="grid grid-cols-3 {{ $i % 2 === 0 ? 'bg-white' : 'bg-slate-50/50' }} border-t border-slate-100">
                        <div class="p-4 sm:p-5 text-sm text-slate-700 font-medium">{{ $label }}</div>
                        <div class="p-4 sm:p-5 text-center border-x border-slate-100">
                            @if($seo)
                                <svg class="w-5 h-5 text-emerald-500 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <svg class="w-5 h-5 text-slate-300 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                            @endif
                        </div>
                        <div class="p-4 sm:p-5 text-center">
                            @if($cited)
                                <svg class="w-5 h-5 text-brand-600 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else
                                <svg class="w-5 h-5 text-slate-300 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="text-center text-xs text-slate-400 mt-4">SEO and AI visibility are complementary. Use both for complete search coverage.</p>
        </div>
    </div>
</section>

{{-- ============ INDIA DATA ============ --}}
<section class="py-20 sm:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="max-w-4xl mx-auto">
            <div class="rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800 p-8 sm:p-12 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-brand-600/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="relative">
                    <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">A 300,000-domain study found <em>no</em> correlation between llms.txt files and being cited</h2>
                    <p class="text-slate-400 mt-4 max-w-2xl mx-auto leading-relaxed">Half the market sells llms.txt as the fix. We'll tell you what actually moves. Our methodology is published and our weights are fixed — no quietly changing definitions.</p>
                    <a href="{{ route('methodology') }}" class="tap inline-flex items-center gap-2 px-6 py-3 mt-8 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">
                        Read our methodology
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="py-20 sm:py-28 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">What teams say</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">Built for teams that<br class="hidden sm:block"> move fast</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach([
                ['quote' => 'We discovered that 87% of AI citations for our category came from marketplace listings we had zero control over. Three months of focused work and our own-domain share went from 6% to 29%.', 'name' => 'Head of Growth', 'company' => 'D2C Skincare Brand'],
                ['quote' => 'As an agency managing 15 brands, the multi-project dashboard and white-label reports save us 20+ hours per month. Clients now specifically ask about AI visibility.', 'name' => 'Strategy Director', 'company' => 'Digital Marketing Agency'],
                ['quote' => 'The action center is what sold us. Not just data — actual work orders our content team can execute. The Reddit angle alone drove measurable lift in AI citations within 6 weeks.', 'name' => 'VP Marketing', 'company' => 'E-commerce Platform'],
            ] as $t)
                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <blockquote class="text-sm text-slate-600 leading-relaxed">"{{ $t['quote'] }}"</blockquote>
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <p class="text-sm font-semibold text-slate-900">{{ $t['name'] }}</p>
                        <p class="text-xs text-slate-500">{{ $t['company'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="py-20 sm:py-28">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-12">
            <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">FAQ</span>
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Frequently asked questions</h2>
        </div>

        <div class="space-y-3">
            @php
                $faqs = [
                    ['q' => 'What is AI visibility?', 'a' => 'AI visibility measures how often and how prominently your brand appears when AI assistants like ChatGPT, Gemini, and Perplexity answer questions about your product category. It tracks which sources AI reads and whether your brand is cited from your own domain or third-party platforms.'],
                    ['q' => 'How does the free audit work?', 'a' => 'Enter your brand name, website, and product category. We run real buyer-intent prompts across ChatGPT, Perplexity, and Gemini, then show you your visibility score, owned-domain citation share, and which competitors AI names instead of you. Results appear in about 60 seconds.'],
                    ['q' => 'Which AI engines do you track?', 'a' => 'We track ChatGPT (OpenAI Responses API with web search), Perplexity (API), Gemini (with Google Search grounding), and Google AI Overviews (via SERP provider). We query these programmatically, not by scraping consumer interfaces.'],
                    ['q' => 'How is this different from traditional SEO?', 'a' => 'Traditional SEO optimizes for search engine rankings. AI visibility (GEO — Generative Engine Optimization) optimizes for inclusion in AI-generated answers. AI engines read different sources than Google\'s crawler, cite URLs differently, and weight brand mentions through their own logic.'],
                    ['q' => 'Do I need technical knowledge to use the platform?', 'a' => 'No. The platform gives you plain-language work orders with copy-paste assets. Your content team, marketplace team, or agency can execute them without any developer involvement.'],
                    ['q' => 'Can I track multiple brands?', 'a' => 'Yes. Every plan includes at least one brand project, and higher tiers support multiple brands. Agency plans include white-label reports and unlimited seats.'],
                ];
            @endphp

            @foreach($faqs as $i => $faq)
                <div class="rounded-xl border border-slate-200 bg-white" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="text-sm font-semibold text-slate-900 pr-4">{{ $faq['q'] }}</span>
                        <svg class="w-5 h-5 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse class="px-5 pb-5">
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FINAL CTA ============ --}}
<section class="py-20 sm:py-28 bg-slate-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight">Stop being invisible<br class="hidden sm:block"> in AI search</h2>
        <p class="text-lg text-slate-400 mt-4 max-w-xl mx-auto leading-relaxed">Run a free audit right now. See your visibility score, who AI names instead of you, and exactly which sources it reads.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mt-10">
            <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors shadow-lg">
                Run free audit
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            <a href="{{ route('pricing') }}" class="tap inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl border border-slate-700 text-white font-semibold text-sm hover:bg-slate-900 transition-colors">
                View pricing
            </a>
        </div>
        <p class="text-xs text-slate-600 mt-6">No credit card required · Results in 60 seconds · Cancel anytime</p>
    </div>
</section>

{{-- ============ RECENT BLOG ============ --}}
@if($posts->count())
<section class="py-20 sm:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Resources</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Latest insights</h2>
            </div>
            <a href="{{ route('blog') }}" class="tap hidden sm:inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">
                All articles
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="group rounded-2xl border border-slate-200 bg-white p-6 hover:border-brand-200 hover:shadow-lg hover:shadow-brand-50 transition-all">
                    @if($post->category)<span class="text-xs font-semibold text-brand-600 uppercase tracking-wider">{{ $post->category->name }}</span>@endif
                    <h3 class="font-semibold text-slate-900 mt-2 leading-snug group-hover:text-brand-700 transition-colors">{{ $post->title }}</h3>
                    <p class="text-sm text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ $post->summary() }}</p>
                    <p class="text-xs text-slate-400 mt-4 flex items-center gap-2">
                        <span>{{ $post->published_at?->format('d M Y') }}</span>
                        <span>·</span>
                        <span>{{ $post->readingTime() }} min read</span>
                    </p>
                </a>
            @endforeach
        </div>
        <div class="mt-8 text-center sm:hidden">
            <a href="{{ route('blog') }}" class="tap inline-flex items-center gap-1 text-sm font-semibold text-brand-600">All articles <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></a>
        </div>
    </div>
</section>
@endif

@endsection
