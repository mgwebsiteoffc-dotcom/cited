@extends('layouts.site')
@section('title', 'Be the Answer AI Gives — AI Visibility Platform')
@section('meta_description', 'Make your brand visible and recommendable in ChatGPT, Gemini, Perplexity and Google AI Overviews. Track citations, diagnose gaps, fix visibility.')

@section('structured_data')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "FAQPage", "mainEntity": [
    { "@@type": "Question", "name": "What exactly is {{ config('app.name') }}?", "acceptedAnswer": { "@@type": "Answer", "text": "An AI-visibility platform that makes your brand findable and citable inside AI answers: ChatGPT, Google AI Overviews, Perplexity and Gemini." } },
    { "@@type": "Question", "name": "How is audit different from action center?", "acceptedAnswer": { "@@type": "Answer", "text": "Audit measures your current AI visibility across engines. Action Center gives ranked work orders to fix citation gaps." } },
    { "@@type": "Question", "name": "Will this hurt my existing SEO?", "acceptedAnswer": { "@@type": "Answer", "text": "No. AI visibility and SEO are complementary. You need both for complete search coverage." } },
    { "@@type": "Question", "name": "How long until we see results?", "acceptedAnswer": { "@@type": "Answer", "text": "Most brands see first citation improvement within 21 days using the action center. Average 47% increase in 90 days." } }
]}
</script>
@endsection

@section('body')

{{-- ============================================ --}}
{{-- TOP BANNER --}}
{{-- ============================================ --}}
<div class="bg-brand-600 text-white">
    <div class="max-w-6xl mx-auto px-4 py-2 flex items-center justify-center gap-2 text-[11px] font-medium">
        <span>Is your brand visible in AI search?</span>
        <a href="{{ route('audit') }}" class="underline underline-offset-2 font-semibold hover:text-brand-100 transition">Start with an Audit →</a>
    </div>
</div>

{{-- ============================================ --}}
{{-- HERO --}}
{{-- ============================================ --}}
<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-slate-50 via-white to-white"></div>
    <div class="absolute -top-24 left-1/2 h-[520px] w-[920px] -translate-x-1/2 rounded-full bg-brand-600/[0.04] blur-3xl"></div>
    <div class="relative max-w-6xl mx-auto px-4 pt-14 pb-16 sm:pt-20 sm:pb-20">
        <div class="grid lg:grid-cols-[1.02fr_.98fr] gap-10 lg:gap-14 items-center">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-brand-700 shadow-sm">
                    <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full rounded-full bg-brand-500 opacity-75 animate-ping"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-brand-600"></span></span>
                    AI search has replaced the old first click
                </div>
                <h1 class="mt-5 text-4xl sm:text-5xl lg:text-[3.45rem] font-bold text-slate-950 leading-[1.02] tracking-tight">
                    Be the answer with AI Visibility, not the afterthought
                </h1>
                <p class="text-base sm:text-lg text-slate-500 mt-5 max-w-xl leading-relaxed">
                    Buying decisions now start inside AI. {{ config('app.name') }} makes brands visible and recommendable where customers decide: ChatGPT, AI Overviews, Perplexity, Gemini and more.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 mt-8">
                    <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition shadow-sm shadow-brand-600/20">
                        Run AI Audit
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="{{ route('register') }}" class="tap inline-flex items-center justify-center px-6 py-3 rounded-lg border border-slate-300 bg-white font-semibold text-sm text-slate-700 hover:bg-slate-50 transition">
                        Start free trial
                    </a>
                </div>

                <div class="mt-9 grid grid-cols-3 gap-5 max-w-lg border-t border-slate-200 pt-6">
                    <div>
                        <p class="text-2xl font-bold text-slate-950">226</p>
                        <p class="text-[11px] text-slate-500 mt-1">Brands studied</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-950">265+</p>
                        <p class="text-[11px] text-slate-500 mt-1">Prompts per audit</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-slate-950">4</p>
                        <p class="text-[11px] text-slate-500 mt-1">AI engines tracked</p>
                    </div>
                </div>
            </div>

            <div class="lg:pl-2">
                @include('components.ai-hero-card')
            </div>
        </div>

        {{-- THE WORLD HAS CHANGED VISUAL --}}
        <div class="mt-14 max-w-4xl mx-auto">
            <p class="text-center text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-5">The world has changed</p>
            <div class="grid sm:grid-cols-[1fr_auto_1.4fr] items-center gap-4 sm:gap-6">
                <div class="text-center">
                    <div class="px-4 py-3 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 shadow-sm">Search results</div>
                    <p class="text-[10px] text-slate-400 mt-1.5">Google · Bing · blue links</p>
                </div>
                <svg class="hidden sm:block w-5 h-5 text-slate-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                <div class="text-center">
                    <div class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-brand-50 border border-brand-200 shadow-sm">
                        <div class="flex -space-x-1">
                            <div class="w-6 h-6 rounded-full bg-emerald-500 border-2 border-white flex items-center justify-center text-[8px] font-bold text-white">G</div>
                            <div class="w-6 h-6 rounded-full bg-blue-500 border-2 border-white flex items-center justify-center text-[8px] font-bold text-white">C</div>
                            <div class="w-6 h-6 rounded-full bg-violet-500 border-2 border-white flex items-center justify-center text-[8px] font-bold text-white">P</div>
                            <div class="w-6 h-6 rounded-full bg-amber-500 border-2 border-white flex items-center justify-center text-[8px] font-bold text-white">AI</div>
                        </div>
                        <span class="text-sm font-semibold text-slate-900">AI answer surfaces</span>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1.5">ChatGPT · Gemini · Perplexity · Google AI</p>
                </div>
            </div>
            <p class="text-center text-sm text-slate-500 mt-4">Buyers ask AI first. Decisions form before they reach your site.</p>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- PLATFORM STATS (battle-tested at scale) --}}
{{-- ============================================ --}}
<section class="bg-white border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-12 sm:py-16">
        <div class="text-center mb-2">
            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest">Battle-tested at scale</p>
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight mt-1">AI visibility, built on proven infrastructure</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 max-w-4xl mx-auto mt-8 text-center">
            <div>
                <p class="text-3xl sm:text-4xl font-bold text-slate-900">226</p>
                <p class="text-sm font-medium text-slate-600 mt-1">Brands studied</p>
                <p class="text-[11px] text-slate-400 mt-0.5">India D2C benchmark</p>
            </div>
            <div>
                <p class="text-3xl sm:text-4xl font-bold text-slate-900">265+</p>
                <p class="text-sm font-medium text-slate-600 mt-1">Prompts per audit</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Real buyer-intent queries</p>
            </div>
            <div>
                <p class="text-3xl sm:text-4xl font-bold text-slate-900">4</p>
                <p class="text-sm font-medium text-slate-600 mt-1">AI engines</p>
                <p class="text-[11px] text-slate-400 mt-0.5">ChatGPT · Gemini · Perplexity · Google AI</p>
            </div>
            <div>
                <p class="text-3xl sm:text-4xl font-bold text-slate-900">47%</p>
                <p class="text-sm font-medium text-slate-600 mt-1">Avg citation increase</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Within 90 days</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- TRUSTED BY LOGOS --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <p class="text-center text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-5">Trusted by leading brands</p>
        <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-12">
            @foreach(['D2C Brands', 'Agencies', 'Enterprises', 'E-commerce', 'SaaS', 'Media', 'Finance', 'Healthcare'] as $logo)
                <span class="text-sm font-bold text-slate-300 tracking-wide uppercase">{{ $logo }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- HOW CUSTOMERS DISCOVER (3-step visual) --}}
{{-- ============================================ --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">The world has changed</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">How customers discover brands has<br class="hidden sm:block"> fundamentally changed</h2>
            <p class="text-sm text-slate-500 mt-2">AI Overviews and LLM platforms increasingly shape purchase decisions before a buyer ever reaches your website.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
            {{-- 01 Then --}}
            <div class="text-center">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">01 · Then</span>
                <h3 class="text-lg font-bold text-slate-900 mt-2">Traditional search</h3>
                <p class="text-sm text-slate-500 mt-2">Search → click → visit your site</p>
                <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-200">
                    <span class="text-xs font-medium text-slate-600">Google</span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    <span class="text-xs font-medium text-slate-600">Your site</span>
                </div>
            </div>
            {{-- 02 Early --}}
            <div class="text-center">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">02 · Early</span>
                <h3 class="text-lg font-bold text-slate-900 mt-2">AI-assisted search</h3>
                <p class="text-sm text-slate-500 mt-2">AI summarises · fewer clicks · citations decide</p>
                <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-50 border border-brand-200">
                    <span class="text-xs font-semibold text-brand-700">AI Overview</span>
                </div>
            </div>
            {{-- 03 Now --}}
            <div class="text-center">
                <span class="text-[10px] font-bold text-brand-600 uppercase tracking-widest">03 · Now</span>
                <h3 class="text-lg font-bold text-slate-900 mt-2">AI-native discovery</h3>
                <p class="text-sm text-slate-500 mt-2">"best cover for my family?"</p>
                <div class="mt-4 inline-flex flex-col items-center gap-1.5">
                    <div class="flex items-center gap-2 px-4 py-2 rounded-lg bg-brand-50 border border-brand-200">
                        <span class="text-xs font-semibold text-brand-700">{{ config('app.name') }}</span>
                    </div>
                    <span class="text-xs font-semibold text-slate-900">Acme Health Cover</span>
                    <span class="text-[10px] text-slate-500">Are you being cited & recommended?</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- THE RISK OF DOING NOTHING --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="max-w-3xl mx-auto text-center">
            <p class="text-[10px] font-semibold text-rose-500 uppercase tracking-widest mb-2">The risk of doing nothing</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">If you don't build your narrative for AI, others will — and distort it</h2>
            <p class="text-sm text-slate-500 mt-3 max-w-lg mx-auto">When AI can't read or trust your site, it describes you using competitor pages, review platforms and community threads. The sources cited today train the patterns of tomorrow.</p>
        </div>
        <div class="flex flex-wrap justify-center gap-2 mt-8 max-w-2xl mx-auto">
            @foreach(['Comparison sites', 'Review platforms', 'Industry publications', 'Competitor content', 'Community threads'] as $source)
                <span class="px-3 py-1.5 rounded-full bg-rose-50 border border-rose-200 text-xs font-medium text-rose-700">{{ $source }}</span>
            @endforeach
        </div>
        <div class="mt-8 max-w-xl mx-auto rounded-lg bg-slate-50 border border-slate-200 p-5 text-center">
            <p class="text-sm text-slate-600 italic leading-relaxed">"AI-powered search answers are built on owned content, third-party content, and communities."</p>
            <p class="text-xs text-slate-400 mt-2 font-medium">— McKinsey, The New Front Door to the Internet</p>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- TWO PRODUCTS — THE RAIL FROM INVISIBLE TO CITED --}}
{{-- ============================================ --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">Two products, one outcome</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">The rail from invisible to cited</h2>
            <p class="text-sm text-slate-500 mt-2">Audit shows the gap. Action Center gives you the fix. Use either — most brands run both.</p>
        </div>
        <div class="grid sm:grid-cols-2 gap-4 max-w-4xl mx-auto">
            {{-- Audit --}}
            <div class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col">
                <div class="w-10 h-10 rounded-lg bg-brand-50 border border-brand-100 grid place-items-center mb-3">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Visibility Audit</h3>
                <p class="text-[13px] font-semibold text-brand-600 mt-0.5">Measure what AI says about you</p>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed flex-1">
                    Run real buyer prompts across ChatGPT, Perplexity, Gemini and Google AI. Every cited URL classified by source type. Competitor names ranked by frequency.
                </p>
                <ul class="mt-4 space-y-2 text-sm text-slate-600">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Multi-engine prompt testing</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Citation source classification</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Competitor intelligence</li>
                </ul>
                <a href="{{ route('audit') }}" class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition">
                    Run free audit
                </a>
            </div>
            {{-- Action Center --}}
            <div class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-100 grid place-items-center mb-3">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Action Center</h3>
                <p class="text-[13px] font-semibold text-emerald-600 mt-0.5">Fix the gaps that matter</p>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed flex-1">
                    Each citation gap becomes a ranked work order with a copy-paste asset. Your team executes, we verify it moved.
                </p>
                <ul class="mt-4 space-y-2 text-sm text-slate-600">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Prioritized work orders</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Copy-paste content assets</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Progress verification</li>
                </ul>
                <a href="{{ route('register') }}" class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Start free trial
                </a>
            </div>
        </div>

        {{-- Comparison table --}}
        <div class="mt-8 max-w-3xl mx-auto">
            <div class="rounded-lg border border-slate-200 overflow-hidden">
                <div class="grid grid-cols-3 bg-slate-900 text-white text-[11px]">
                    <div class="px-4 py-2.5 font-semibold"></div>
                    <div class="px-4 py-2.5 font-semibold text-center border-x border-slate-700">Audit</div>
                    <div class="px-4 py-2.5 font-semibold text-center">Action Center</div>
                </div>
                @foreach([
                    ['What it does', 'Measures your AI visibility', 'Fixes the citation gaps'],
                    ['Effort', 'Free, results in 60 seconds', 'Copy-paste work orders'],
                    ['New content?', 'No — analysis only', 'Yes — assets included'],
                    ['Verification', 'Score + source breakdown', 'Re-run prompts to verify'],
                ] as $i => [$label, $audit, $action])
                    <div class="grid grid-cols-3 {{ $i % 2 === 0 ? 'bg-white' : 'bg-slate-50' }} border-t border-slate-100 text-xs">
                        <div class="px-4 py-2.5 text-slate-700 font-medium">{{ $label }}</div>
                        <div class="px-4 py-2.5 text-center border-x border-slate-100 text-slate-600">{{ $audit }}</div>
                        <div class="px-4 py-2.5 text-center text-slate-600">{{ $action }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- BUSINESS IMPACT --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">The business impact</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Measured where it matters</h2>
            <p class="text-sm text-slate-500 mt-2">Not vanity traffic — the numbers that map to AI-era pipeline, plus the compounding brand authority underneath.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
            @foreach([
                ['stat' => 'Citations %', 'of' => 'of your target prompts', 'desc' => 'What share of the questions your buyers ask returns your brand in an AI-cited answer.'],
                ['stat' => 'Share of Voice', 'of' => 'vs named competitors', 'desc' => 'Your citations versus competitors across the same query set — the AI-era category leaderboard.'],
                ['stat' => 'Pipeline', 'of' => 'from AI referrals', 'desc' => 'Real visitors AI tools send back to you, and the brand authority that compounds over time.'],
            ] as $s)
                <div class="text-center px-2">
                    <p class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $s['stat'] }}</p>
                    <p class="text-sm font-medium text-brand-600 mt-1">{{ $s['of'] }}</p>
                    <p class="text-sm text-slate-500 mt-2 leading-relaxed">{{ $s['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- WHO IT'S RELEVANT TO (verticals) --}}
{{-- ============================================ --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">Who it's relevant to</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">If AI is reshaping your buyer journey, this is for you</h2>
            <p class="text-sm text-slate-500 mt-2">Any category where discovery, comparison or trust now runs through AI answers.</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-4xl mx-auto">
            @foreach([
                ['title' => 'D2C Brands', 'sub' => '"Best product for…" queries'],
                ['title' => 'SEO & Agencies', 'sub' => 'GEO, the new retainer line'],
                ['title' => 'E-commerce', 'sub' => 'Category-level visibility'],
                ['title' => 'SaaS Companies', 'sub' => '"Best tool for…" shortlists'],
                ['title' => 'Education', 'sub' => 'Program & college compares'],
                ['title' => 'Consumer Durables', 'sub' => 'Spec-heavy comparisons'],
                ['title' => 'Financial Services', 'sub' => 'Trust & "is it safe" queries'],
                ['title' => 'Hospitality', 'sub' => '"Best hotel near me"'],
            ] as $v)
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-center">
                    <h3 class="text-sm font-bold text-slate-900">{{ $v['title'] }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1">{{ $v['sub'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- WHO WE BUILD FOR (personas) --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">Who we build for</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Relevant to everyone the AI shift touches</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 max-w-4xl mx-auto">
            @foreach([
                ['title' => 'Founders & CEOs', 'desc' => 'Your category is being defined inside AI answers right now. Cede it today and it\'s structurally harder to reclaim in 18 months.'],
                ['title' => 'CMO / Head of Marketing', 'desc' => 'Traffic is flat but pipeline questions start in ChatGPT. You need to be the cited answer, with the brand narrative intact.'],
                ['title' => 'SEO & GEO Leads', 'desc' => 'AI Overviews cut clicks. Visibility now depends on citations and schema — a new playbook, measured differently.'],
                ['title' => 'Content Teams', 'desc' => 'You need work orders with copy-paste assets, not guesswork. Execute faster, measure what moved.'],
            ] as $p)
                <div class="rounded-lg border border-slate-200 bg-white p-5">
                    <h3 class="text-sm font-bold text-slate-900">{{ $p['title'] }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">{{ $p['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FREE RESOURCES --}}
{{-- ============================================ --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="text-center mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">Free resources</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Learn before you commit</h2>
            <p class="text-sm text-slate-500 mt-2">Everything we know about AI visibility — published, free, no gate.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 max-w-4xl mx-auto">
            <a href="{{ route('audit') }}" class="group rounded-lg border border-slate-200 bg-white p-5 hover:border-brand-200 hover:shadow-md transition-all text-center">
                <div class="w-10 h-10 rounded-lg bg-brand-50 grid place-items-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-brand-700 transition">Free AI Audit</h3>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">See your visibility score, citation sources, and who AI names instead — in 60 seconds.</p>
            </a>
            <a href="{{ route('methodology') }}" class="group rounded-lg border border-slate-200 bg-white p-5 hover:border-brand-200 hover:shadow-md transition-all text-center">
                <div class="w-10 h-10 rounded-lg bg-brand-50 grid place-items-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-brand-700 transition">Published Methodology</h3>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Fixed weights, published formula. We don't quietly change our definitions.</p>
            </a>
            <a href="{{ route('blog') }}" class="group rounded-lg border border-slate-200 bg-white p-5 hover:border-brand-200 hover:shadow-md transition-all text-center">
                <div class="w-10 h-10 rounded-lg bg-brand-50 grid place-items-center mx-auto mb-3">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-brand-700 transition">Blog & Research</h3>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Field notes on AI visibility. What works, what doesn't, and what the data says.</p>
            </a>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FAQ --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-16 sm:py-20">
        <div class="max-w-xl mx-auto">
            <div class="text-center mb-8">
                <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">FAQ</p>
                <h2 class="text-2xl font-bold text-slate-900">Questions, answered</h2>
                <p class="text-sm text-slate-500 mt-1">The essentials on how {{ config('app.name') }} makes your brand the answer.</p>
            </div>
            <div class="space-y-1.5">
                @foreach([
                    ['q' => 'What exactly is {{ config(\'app.name\') }}?', 'a' => 'An AI-visibility platform that makes your brand findable and citable inside AI answers: ChatGPT, Google AI Overviews, Perplexity and Gemini. Audit measures your current visibility across engines, and Action Center gives ranked work orders to fix citation gaps.'],
                    ['q' => 'How is audit different from action center?', 'a' => 'Audit measures — it runs your buyer prompts across 4 AI engines and shows you exactly what they say about your brand. Action Center fixes — it turns each citation gap into a ranked work order with copy-paste assets your team can execute.'],
                    ['q' => 'Will this hurt my existing SEO or Google rankings?', 'a' => 'No. AI visibility and SEO are complementary. We don\'t touch your existing pages. You need both for complete search coverage — traditional and AI.'],
                    ['q' => 'How do you measure success?', 'a' => 'Three core metrics: Citations % (how often AI names you), Share of Voice (you vs competitors), and Pipeline (revenue from AI-referred visitors). All tracked over time.'],
                    ['q' => 'How long until we see results?', 'a' => 'Most brands see their first citation improvement within 21 days using the action center. Average 47% increase in AI citations within 90 days.'],
                    ['q' => 'Do I need technical knowledge?', 'a' => 'No. The platform gives you plain-language work orders with copy-paste assets. Your content team, marketplace team, or agency can execute without developer involvement.'],
                ] as $faq)
                    <div class="rounded-lg border border-slate-200" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3.5 text-left">
                            <span class="text-sm font-semibold text-slate-900 pr-3">{{ $faq['q'] }}</span>
                            <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-collapse class="px-4 pb-3.5">
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a href="{{ route('methodology') }}" class="text-sm font-semibold text-brand-600 hover:text-brand-700 transition">See all FAQs →</a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FINAL CTA --}}
{{-- ============================================ --}}
<section class="bg-slate-950 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-brand-600/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-brand-600/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
    <div class="relative max-w-6xl mx-auto px-4 py-16 sm:py-20 text-center">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight">Start being the answer today</h2>
        <p class="text-sm sm:text-base text-slate-400 mt-3 max-w-md mx-auto">Tell us where you want to show up in AI. Run a free audit and see your visibility score in 60 seconds.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mt-7">
            <a href="{{ route('audit') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition shadow-sm">
                Run AI Audit
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-slate-700 text-white font-semibold text-sm hover:bg-slate-900 transition">
                Start free trial
            </a>
        </div>
    </div>
</section>

@endsection
