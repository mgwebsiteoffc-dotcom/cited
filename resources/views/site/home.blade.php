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
            "acceptedAnswer": { "@@type": "Answer", "text": "AI visibility measures how often and how prominently your brand appears when AI assistants like ChatGPT, Gemini, and Perplexity answer questions about your product category." }
        },
        {
            "@@type": "Question",
            "name": "How does the free audit work?",
            "acceptedAnswer": { "@@type": "Answer", "text": "Enter your brand name, website, and product category. We run real buyer-intent prompts across ChatGPT, Perplexity, and Gemini, then show you your visibility score and which competitors AI names instead of you." }
        },
        {
            "@@type": "Question",
            "name": "Which AI engines do you track?",
            "acceptedAnswer": { "@@type": "Answer", "text": "ChatGPT (OpenAI Responses API), Perplexity (API), Gemini (Google Search grounding), and Google AI Overviews (SERP provider). We query programmatically, not by scraping." }
        },
        {
            "@@type": "Question",
            "name": "How is this different from traditional SEO?",
            "acceptedAnswer": { "@@type": "Answer", "text": "Traditional SEO optimizes for search rankings. AI visibility (GEO) optimizes for inclusion in AI-generated answers. AI engines read different sources and cite URLs differently." }
        }
    ]
}
</script>
@endsection

@section('body')

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 to-white">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-brand-600/[0.04] rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-12 sm:pt-16 sm:pb-16">
        <div class="max-w-3xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 border border-brand-200/60 mb-5">
                <span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span><span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-brand-500"></span></span>
                <span class="text-[11px] font-semibold text-brand-700 tracking-wide uppercase">Generative Engine Optimization</span>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 leading-[1.1] tracking-tight">
                AI cites your category from everywhere
                <span class="relative inline-block">
                    except your website
                    <svg class="absolute -bottom-1 left-0 w-full h-2 text-brand-400/40" viewBox="0 0 300 12" fill="none"><path d="M2 8c50-6 100-6 148-2s100 4 148-2" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                </span>
            </h1>
            <p class="text-base sm:text-lg text-slate-500 mt-4 max-w-xl mx-auto leading-relaxed">
                ChatGPT, Gemini and Perplexity answer buyer questions every day. <strong class="text-slate-700">96% of citations land on someone else.</strong> We show you where — and give your team the work order to fix it.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
                <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/20">
                    Run a free audit
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('pricing') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-slate-200 bg-white font-semibold text-sm text-slate-700 hover:border-slate-300 transition-all">See pricing</a>
            </div>
            <div class="flex items-center justify-center gap-5 mt-4 text-xs text-slate-400">
                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>No credit card</span>
                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Results in 60s</span>
                <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>4 engines</span>
            </div>
        </div>

        {{-- Dashboard Image --}}
        <div class="mt-10 max-w-4xl mx-auto">
            <div class="rounded-xl border border-slate-200 bg-white shadow-2xl shadow-slate-200/50 overflow-hidden">
                <div class="bg-slate-100 px-4 py-2 flex items-center gap-2 border-b border-slate-200">
                    <div class="flex gap-1.5"><div class="w-2.5 h-2.5 rounded-full bg-red-400"></div><div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div><div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div></div>
                    <div class="flex-1 mx-3"><div class="bg-white rounded px-2 py-1 text-[10px] text-slate-400 flex items-center gap-1.5 max-w-xs mx-auto"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>app.getcited.io/dashboard</div></div>
                </div>
                <img src="{{ asset('images/dashboard-preview.png') }}" alt="{{ config('app.name') }} dashboard showing AI visibility metrics, citation sources, and visibility score" class="w-full" loading="eager">
            </div>
        </div>
    </div>
</section>

{{-- ============ LOGO BAR ============ --}}
<section class="border-y border-slate-100 bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <p class="text-center text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-5">Trusted by brands and agencies worldwide</p>
        <div class="flex flex-wrap justify-center items-center gap-6 sm:gap-10 opacity-40">
            @foreach(['D2C Brands', 'Agencies', 'Enterprises', 'E-commerce', 'SaaS', 'Media'] as $logo)
                <div class="text-slate-500 font-bold text-xs tracking-wide uppercase">{{ $logo }}</div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ STATS WITH VISUAL ============ --}}
<section class="py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">The data</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">The AI search landscape is shifting beneath you</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                ['stat' => '4.1%', 'label' => 'of AI citations point at the brand\'s own domain', 'detail' => '226 Indian brands, 5 engines', 'color' => 'text-rose-600', 'bg' => 'bg-rose-50', 'border' => 'border-rose-100'],
                ['stat' => '96%', 'label' => 'of citations land on third-party platforms', 'detail' => 'Amazon, Reddit, YouTube dominate', 'color' => 'text-amber-600', 'bg' => 'bg-amber-50', 'border' => 'border-amber-100'],
                ['stat' => '0.737', 'label' => 'correlation: YouTube → AI visibility', 'detail' => 'Stronger than backlinks (0.218)', 'color' => 'text-brand-600', 'bg' => 'bg-brand-50', 'border' => 'border-brand-100'],
                ['stat' => '~40%', 'label' => 'of AI answers cite Reddit', 'detail' => 'Most-cited source across engines', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'border' => 'border-emerald-100'],
            ] as $s)
                <div class="rounded-xl {{ $s['bg'] }} border {{ $s['border'] }} p-5">
                    <p class="text-3xl sm:text-4xl font-bold {{ $s['color'] }}">{{ $s['stat'] }}</p>
                    <p class="text-sm font-semibold text-slate-900 mt-2 leading-snug">{{ $s['label'] }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $s['detail'] }}</p>
                </div>
            @endforeach
        </div>
        {{-- Citation Gap Visual --}}
        <div class="mt-8 max-w-2xl mx-auto">
            <img src="{{ asset('images/citation-gap.png') }}" alt="Citation gap analysis showing 96% of AI citations go to third-party platforms" class="w-full rounded-xl border border-slate-200 shadow-sm" loading="lazy">
        </div>
    </div>
</section>

{{-- ============ HOW IT WORKS (with images) ============ --}}
<section class="py-14 sm:py-20 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-semibold text-brand-400 uppercase tracking-widest">How it works</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight mt-2">Three steps to AI visibility</h2>
        </div>
        <div class="grid lg:grid-cols-3 gap-6">
            @foreach([
                ['n' => '01', 'title' => 'Measure', 'desc' => 'We run your category\'s real buyer prompts across ChatGPT, Perplexity, Gemini and Google AI Overviews. Every prompt runs twice per engine.', 'img' => 'workflow-measure.png'],
                ['n' => '02', 'title' => 'Diagnose', 'desc' => 'Every cited URL is classified: owned, marketplace, community, video, editorial. See exactly where your category\'s answers come from.', 'img' => 'workflow-diagnose.png'],
                ['n' => '03', 'title' => 'Fix', 'desc' => 'Each gap becomes a ranked work order with a copy-paste asset. Execute the work, re-run prompts, watch your citation share move.', 'img' => 'workflow-fix.png'],
            ] as $step)
                <div class="rounded-xl bg-slate-900 border border-slate-800 overflow-hidden">
                    <img src="{{ asset('images/' . $step['img']) }}" alt="{{ $step['title'] }} step illustration" class="w-full h-40 object-cover" loading="lazy">
                    <div class="p-5">
                        <span class="text-[10px] font-bold text-brand-400 tracking-widest uppercase">Step {{ $step['n'] }}</span>
                        <h3 class="text-lg font-bold text-white mt-1">{{ $step['title'] }}</h3>
                        <p class="text-sm text-slate-400 mt-1.5 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FEATURES (compact grid) ============ --}}
<section class="py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Platform</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Everything you need to own the AI conversation</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach([
                ['title' => 'Multi-Engine Tracking', 'desc' => 'ChatGPT, Perplexity, Gemini and Google AI Overviews. See which engines cite you.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>'],
                ['title' => 'Citation Source Graph', 'desc' => 'Every URL classified: owned, marketplace, community, video, editorial.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>'],
                ['title' => 'Action Center', 'desc' => 'Ranked work orders with copy-paste assets for each citation gap.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
                ['title' => 'Competitor Intelligence', 'desc' => 'Track who AI names instead of you, how often, from which sources.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'],
                ['title' => 'GA4 Revenue Attribution', 'desc' => 'See traffic and revenue from AI-referred visitors.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>'],
                ['title' => 'White-Label Reports', 'desc' => 'Client-ready PDFs with your branding. Perfect for agencies.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ] as $f)
                <div class="rounded-xl border border-slate-200 bg-white p-4 hover:border-brand-200 hover:shadow-md transition-all flex gap-3">
                    <div class="h-9 w-9 rounded-lg bg-brand-50 border border-brand-100 grid place-items-center shrink-0">
                        <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $f['icon'] !!}</svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 text-sm">{{ $f['title'] }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $f['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ ACTION CENTER PREVIEW ============ --}}
<section class="py-14 sm:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Action Center</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Not just data — actual work orders</h2>
                <p class="text-sm text-slate-500 mt-3 leading-relaxed">Each citation gap becomes a ranked action with a copy-paste asset. Your content team executes, we verify it moved.</p>
                <div class="mt-5 space-y-3">
                    @foreach([
                        ['Rewrite Amazon listing for "best face serum"', 'High'],
                        ['Create Reddit post: skincare routine thread', 'High'],
                        ['YouTube video brief: ingredient comparison', 'Medium'],
                    ] as [$action, $priority])
                        <div class="flex items-center gap-3 bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $priority === 'High' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">{{ $priority }}</span>
                            <span class="text-xs text-slate-700 truncate">{{ $action }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div>
                <img src="{{ asset('images/action-center-preview.png') }}" alt="Action center showing prioritized work orders for AI citation improvement" class="w-full rounded-xl border border-slate-200 shadow-lg" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ============ COMPARISON ============ --}}
<section class="py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Why {{ config('app.name') }}</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">SEO tools miss the AI layer entirely</h2>
        </div>
        <div class="max-w-3xl mx-auto">
            <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                <div class="grid grid-cols-3 bg-slate-900 text-white text-xs">
                    <div class="px-4 py-3 font-semibold">Capability</div>
                    <div class="px-4 py-3 font-semibold text-center border-x border-slate-700">Traditional SEO</div>
                    <div class="px-4 py-3 font-semibold text-center">{{ config('app.name') }}</div>
                </div>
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
                    <div class="grid grid-cols-3 {{ $i % 2 === 0 ? 'bg-white' : 'bg-slate-50/50' }} border-t border-slate-100 text-xs">
                        <div class="px-4 py-2.5 text-slate-700 font-medium">{{ $label }}</div>
                        <div class="px-4 py-2.5 text-center border-x border-slate-100">
                            @if($seo)<svg class="w-4 h-4 text-emerald-500 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else<svg class="w-4 h-4 text-slate-300 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>@endif
                        </div>
                        <div class="px-4 py-2.5 text-center">
                            @if($cited)<svg class="w-4 h-4 text-brand-600 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else<svg class="w-4 h-4 text-slate-300 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>@endif
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="text-center text-[11px] text-slate-400 mt-3">SEO and AI visibility are complementary. Use both for complete search coverage.</p>
        </div>
    </div>
</section>

{{-- ============ METHODOLOGY CALLOUT ============ --}}
<section class="py-10 sm:py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="rounded-xl bg-gradient-to-br from-slate-900 to-slate-800 p-6 sm:p-8 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-48 h-48 bg-brand-600/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <h2 class="text-xl sm:text-2xl font-bold text-white tracking-tight">A 300,000-domain study found <em>no</em> correlation between llms.txt files and being cited</h2>
                <p class="text-slate-400 mt-2 text-sm max-w-lg mx-auto">Half the market sells llms.txt as the fix. Our methodology is published and our weights are fixed.</p>
                <a href="{{ route('methodology') }}" class="tap inline-flex items-center gap-1.5 px-5 py-2.5 mt-5 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">
                    Read methodology <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="py-14 sm:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">What teams say</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Built for teams that move fast</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach([
                ['quote' => 'We discovered 87% of AI citations came from marketplace listings we had zero control over. Three months later our own-domain share went from 6% to 29%.', 'name' => 'Head of Growth', 'company' => 'D2C Skincare Brand'],
                ['quote' => 'The multi-project dashboard and white-label reports save us 20+ hours per month. Clients now specifically ask about AI visibility.', 'name' => 'Strategy Director', 'company' => 'Digital Marketing Agency'],
                ['quote' => 'The action center is what sold us. Not just data — actual work orders. The Reddit angle alone drove measurable lift in 6 weeks.', 'name' => 'VP Marketing', 'company' => 'E-commerce Platform'],
            ] as $t)
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex gap-0.5 mb-3">@for($i = 0; $i < 5; $i++)<svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                    <blockquote class="text-sm text-slate-600 leading-relaxed">"{{ $t['quote'] }}"</blockquote>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <p class="text-sm font-semibold text-slate-900">{{ $t['name'] }}</p>
                        <p class="text-xs text-slate-500">{{ $t['company'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="py-14 sm:py-20">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">FAQ</span>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight mt-2">Frequently asked questions</h2>
        </div>
        <div class="space-y-2">
            @php
                $faqs = [
                    ['q' => 'What is AI visibility?', 'a' => 'AI visibility measures how often your brand appears when AI assistants answer questions about your product category. It tracks which sources AI reads and whether your brand is cited from your own domain or third-party platforms.'],
                    ['q' => 'How does the free audit work?', 'a' => 'Enter your brand name, website, and product category. We run real buyer-intent prompts across ChatGPT, Perplexity, and Gemini, then show you your visibility score and which competitors AI names instead of you.'],
                    ['q' => 'Which AI engines do you track?', 'a' => 'ChatGPT (OpenAI Responses API), Perplexity (API), Gemini (Google Search grounding), and Google AI Overviews (SERP provider). We query programmatically, not by scraping.'],
                    ['q' => 'How is this different from SEO?', 'a' => 'SEO optimizes for search rankings. GEO (Generative Engine Optimization) optimizes for AI-generated answers. AI engines read different sources and cite URLs differently.'],
                    ['q' => 'Do I need technical knowledge?', 'a' => 'No. You get plain-language work orders with copy-paste assets. Your content team or agency can execute without developer involvement.'],
                ];
            @endphp
            @foreach($faqs as $faq)
                <div class="rounded-lg border border-slate-200 bg-white" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-left">
                        <span class="text-sm font-semibold text-slate-900 pr-3">{{ $faq['q'] }}</span>
                        <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse class="px-4 pb-3"><p class="text-sm text-slate-600 leading-relaxed">{{ $faq['a'] }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FINAL CTA ============ --}}
<section class="py-14 sm:py-20 bg-slate-950">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight">Stop being invisible in AI search</h2>
        <p class="text-base text-slate-400 mt-3 max-w-md mx-auto">Run a free audit right now. See your visibility score, who AI names instead of you, and exactly which sources it reads.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
            <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors shadow-lg">
                Run free audit <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            <a href="{{ route('pricing') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-slate-700 text-white font-semibold text-sm hover:bg-slate-900 transition-colors">View pricing</a>
        </div>
        <p class="text-[11px] text-slate-600 mt-4">No credit card · Results in 60 seconds · Cancel anytime</p>
    </div>
</section>

{{-- ============ BLOG ============ --}}
@if($posts->count())
<section class="py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-6">
            <div>
                <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Resources</span>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-1">Latest insights</h2>
            </div>
            <a href="{{ route('blog') }}" class="tap hidden sm:inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">
                All articles <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="group rounded-xl border border-slate-200 bg-white p-5 hover:border-brand-200 hover:shadow-md transition-all">
                    @if($post->category)<span class="text-[10px] font-semibold text-brand-600 uppercase tracking-wider">{{ $post->category->name }}</span>@endif
                    <h3 class="font-semibold text-slate-900 mt-1.5 text-sm leading-snug group-hover:text-brand-700 transition-colors">{{ $post->title }}</h3>
                    <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">{{ $post->summary() }}</p>
                    <p class="text-[11px] text-slate-400 mt-3">{{ $post->published_at?->format('d M Y') }} · {{ $post->readingTime() }} min</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
