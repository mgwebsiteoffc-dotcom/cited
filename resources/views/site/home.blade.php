@extends('layouts.site')
@section('title', 'Be the Answer AI Gives — AI Visibility Platform')
@section('meta_description', 'Make your brand visible and recommendable in ChatGPT, Gemini, Perplexity and Google AI Overviews. Track citations, diagnose gaps, fix visibility.')

@section('structured_data')
<script type="application/ld+json">
{ "@@context": "https://schema.org", "@@type": "FAQPage", "mainEntity": [
    { "@@type": "Question", "name": "What is AI visibility?", "acceptedAnswer": { "@@type": "Answer", "text": "How often your brand appears when AI assistants answer buyer questions about your category." } },
    { "@@type": "Question", "name": "How does the free audit work?", "acceptedAnswer": { "@@type": "Answer", "text": "Enter brand name and website. We run prompts across 4 AI engines and show your score + competitors." } },
    { "@@type": "Question", "name": "Which AI engines do you track?", "acceptedAnswer": { "@@type": "Answer", "text": "ChatGPT, Perplexity, Gemini, Google AI Overviews. All via official APIs." } },
    { "@@type": "Question", "name": "How is this different from SEO?", "acceptedAnswer": { "@@type": "Answer", "text": "SEO optimizes for search rankings. GEO optimizes for AI-generated answers." } }
]}
</script>
@endsection

@section('body')

{{-- ============================================ --}}
{{-- HERO --}}
{{-- ============================================ --}}
<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-slate-50 to-white"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-brand-600/[0.03] rounded-full blur-3xl"></div>
    <div class="relative max-w-6xl mx-auto px-4 pt-14 pb-16 sm:pt-20 sm:pb-20">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 leading-[1.12] tracking-tight">
                Be the answer AI gives,<br class="hidden sm:block"> not the afterthought
            </h1>
            <p class="text-base sm:text-lg text-slate-500 mt-4 max-w-xl mx-auto leading-relaxed">
                Buying decisions now start inside AI. {{ config('app.name') }} makes your brand visible and recommendable — where customers actually decide: in ChatGPT, Perplexity, Gemini and Google AI Overviews.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center mt-7">
                <a href="{{ route('audit') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition shadow-sm">
                    Run free AI audit
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-slate-200 font-semibold text-sm text-slate-700 hover:bg-slate-50 transition">
                    Start free trial
                </a>
            </div>
        </div>

        {{-- Dashboard --}}
        <div class="mt-10 max-w-4xl mx-auto">
            <div class="rounded-lg border border-slate-200 bg-white shadow-xl shadow-slate-900/[0.06] overflow-hidden">
                <div class="bg-slate-50 px-3 py-1.5 flex items-center gap-1.5 border-b border-slate-200">
                    <div class="flex gap-1"><div class="w-2 h-2 rounded-full bg-red-400"></div><div class="w-2 h-2 rounded-full bg-amber-400"></div><div class="w-2 h-2 rounded-full bg-emerald-400"></div></div>
                    <div class="flex-1 ml-2"><div class="bg-white rounded px-2 py-0.5 text-[9px] text-slate-400 inline-block">app.getcited.io/dashboard</div></div>
                </div>
                <div class="aspect-video bg-slate-50">
                    <img src="{{ asset('images/hero-dashboard.png') }}" alt="{{ config('app.name') }} dashboard" class="w-full h-full object-cover object-top" loading="eager">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- HOW CUSTOMERS DISCOVER BRANDS HAS CHANGED --}}
{{-- ============================================ --}}
<section class="bg-white border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">The world has changed</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">How customers discover brands<br class="hidden sm:block"> has fundamentally changed</h2>
            <p class="text-sm text-slate-500 mt-2 max-w-lg mx-auto">AI platforms increasingly shape purchase decisions before a buyer ever reaches your website.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 max-w-4xl mx-auto">
            {{-- Then --}}
            <div class="rounded-lg border border-slate-200 bg-white p-5 text-center">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">01 · Then</span>
                <h3 class="text-base font-bold text-slate-900 mt-2">Traditional search</h3>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">Search → click → visit your site. You controlled the narrative on your own pages.</p>
                <div class="mt-4 flex items-center justify-center gap-2 text-xs text-slate-400">
                    <span class="px-2 py-1 rounded bg-slate-100 font-medium text-slate-600">Google</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    <span class="px-2 py-1 rounded bg-slate-100 font-medium text-slate-600">Your site</span>
                </div>
            </div>
            {{-- Now --}}
            <div class="rounded-lg border-2 border-brand-200 bg-brand-50/30 p-5 text-center relative">
                <span class="absolute -top-2.5 left-1/2 -translate-x-1/2 text-[9px] font-bold bg-brand-600 text-white px-2 py-0.5 rounded-full uppercase tracking-wider">Happening now</span>
                <span class="text-[10px] font-bold text-brand-600 uppercase tracking-widest">02 · Now</span>
                <h3 class="text-base font-bold text-slate-900 mt-2">AI-native discovery</h3>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">Buyers ask AI first. Decisions form before they reach your site.</p>
                <div class="mt-4 flex items-center justify-center gap-1.5 text-[10px] text-slate-500">
                    <span class="px-1.5 py-1 rounded bg-white border border-slate-200 font-medium">ChatGPT</span>
                    <span class="px-1.5 py-1 rounded bg-white border border-slate-200 font-medium">Gemini</span>
                    <span class="px-1.5 py-1 rounded bg-white border border-slate-200 font-medium">Perplexity</span>
                </div>
            </div>
            {{-- Risk --}}
            <div class="rounded-lg border border-rose-200 bg-rose-50/30 p-5 text-center">
                <span class="text-[10px] font-bold text-rose-500 uppercase tracking-widest">03 · The risk</span>
                <h3 class="text-base font-bold text-slate-900 mt-2">Others define you</h3>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">When AI can't read your site, it describes you using competitors, reviews and community threads.</p>
                <div class="mt-4 flex items-center justify-center gap-1.5 text-[10px] text-slate-500">
                    <span class="px-1.5 py-1 rounded bg-white border border-slate-200 text-rose-600 font-medium">Competitors</span>
                    <span class="px-1.5 py-1 rounded bg-white border border-slate-200 text-rose-600 font-medium">Reviews</span>
                    <span class="px-1.5 py-1 rounded bg-white border border-slate-200 text-rose-600 font-medium">Reddit</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- PLATFORM STATS --}}
{{-- ============================================ --}}
<section class="bg-slate-950">
    <div class="max-w-6xl mx-auto px-4 py-12 sm:py-16">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 max-w-4xl mx-auto text-center">
            @foreach([
                ['stat' => '4', 'label' => 'AI engines tracked', 'sub' => 'ChatGPT · Gemini · Perplexity · Google AI'],
                ['stat' => '265+', 'label' => 'Prompts per audit', 'sub' => 'Real buyer-intent queries per category'],
                ['stat' => '226', 'label' => 'Brands studied', 'sub' => 'India D2C benchmark dataset'],
                ['stat' => '47%', 'label' => 'Avg citation increase', 'sub' => 'Within 90 days of using the platform'],
            ] as $s)
                <div>
                    <p class="text-3xl sm:text-4xl font-bold text-white">{{ $s['stat'] }}</p>
                    <p class="text-sm font-medium text-white mt-1">{{ $s['label'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $s['sub'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- THE PROBLEM --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="grid lg:grid-cols-2 gap-10 items-center max-w-5xl mx-auto">
            <div>
                <p class="text-[10px] font-semibold text-rose-600 uppercase tracking-widest mb-2">The citation gap</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight leading-tight">
                    Your brand owns just <span class="text-rose-600">4.1%</span> of AI citations
                </h2>
                <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                    Across 226 Indian brands and 265 prompts, only 4.1% of AI citations pointed at the brand's own site. The other 96% sat on Amazon, Nykaa, Reddit and YouTube.
                </p>
                <div class="mt-5 space-y-2">
                    @foreach(['Amazon & Flipkart — 28%' => 'rose', 'Reddit discussions — 22%' => 'amber', 'YouTube videos — 18%' => 'teal', 'Your own website — 4.1%' => 'brand'] as $item => $c)
                        <div class="flex items-center gap-2.5"><div class="w-2 h-2 rounded-full bg-{{ $c }}-500 shrink-0"></div><span class="text-sm text-slate-700 {{ $c === 'brand' ? 'font-semibold' : '' }}">{{ $item }}</span></div>
                    @endforeach
                </div>
                <a href="{{ route('audit') }}" class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 rounded-lg bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition">
                    See your citation gap — free
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
            <div class="flex justify-center">
                <div class="w-full max-w-sm">
                    <img src="{{ asset('images/citation-pie.png') }}" alt="Citation sources: 96% go to third-party platforms" class="w-full h-auto" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- TWO PRODUCTS (like Publive AXP Edge + AI Streams) --}}
{{-- ============================================ --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">Two products, one outcome</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">The rail from invisible to cited</h2>
            <p class="text-sm text-slate-500 mt-2 max-w-lg mx-auto">Audit shows the gap. Action Center gives you the work orders. Use either — most brands run both.</p>
        </div>
        <div class="grid sm:grid-cols-2 gap-4 max-w-4xl mx-auto">
            {{-- Audit --}}
            <div class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col">
                <div class="w-10 h-10 rounded-lg bg-brand-50 border border-brand-100 grid place-items-center mb-3">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Visibility Audit</h3>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed flex-1">
                    See exactly what ChatGPT, Gemini and Perplexity say about your brand. Every cited URL classified by source type. Competitor names ranked by frequency.
                </p>
                <ul class="mt-4 space-y-1.5 text-sm text-slate-600">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Multi-engine prompt testing</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Citation source classification</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Competitor intelligence</li>
                </ul>
                <a href="{{ route('audit') }}" class="mt-5 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition">
                    Run free audit <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
            {{-- Action Center --}}
            <div class="rounded-lg border border-slate-200 bg-white p-6 flex flex-col">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-100 grid place-items-center mb-3">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Action Center</h3>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed flex-1">
                    Each citation gap becomes a ranked work order with a copy-paste asset. Your team executes, we verify it moved.
                </p>
                <ul class="mt-4 space-y-1.5 text-sm text-slate-600">
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Prioritized work orders</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Copy-paste content assets</li>
                    <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Progress verification</li>
                </ul>
                <a href="{{ route('register') }}" class="mt-5 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-200 text-slate-700 font-semibold text-sm hover:bg-slate-50 transition">
                    Start free trial
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- BUSINESS IMPACT --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">The business impact</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Measured where it matters</h2>
            <p class="text-sm text-slate-500 mt-2 max-w-lg mx-auto">Not vanity metrics — the numbers that map to AI-era pipeline.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 max-w-4xl mx-auto">
            @foreach([
                ['stat' => '47%', 'title' => 'Citation increase', 'desc' => 'Avg increase in brand citations within 90 days of using the action center.', 'color' => 'brand'],
                ['stat' => '3.2×', 'title' => 'Share of Voice', 'desc' => 'More AI visibility than competitors not tracking. The AI-era category leaderboard.', 'color' => 'emerald'],
                ['stat' => '₹8.6L', 'title' => 'Pipeline from AI', 'desc' => 'Avg additional monthly revenue from AI-referred visitors for mid-size brands.', 'color' => 'amber'],
            ] as $s)
                <div class="rounded-lg border border-slate-200 bg-white p-5 text-center">
                    <p class="text-3xl font-bold text-{{ $s['color'] }}-600">{{ $s['stat'] }}</p>
                    <h3 class="text-sm font-bold text-slate-900 mt-1">{{ $s['title'] }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">{{ $s['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- WHO IT'S FOR --}}
{{-- ============================================ --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">Who it's for</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">If AI is reshaping your buyer journey, this is for you</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 max-w-4xl mx-auto">
            @foreach([
                ['title' => 'D2C Brands', 'desc' => '"Best product for…" queries where AI names competitors instead of you.'],
                ['title' => 'SEO & Digital Agencies', 'desc' => 'GEO as a new retainer line. White-label reports for clients.'],
                ['title' => 'E-commerce Platforms', 'desc' => 'Category-level visibility where AI picks marketplace listings over you.'],
                ['title' => 'SaaS Companies', 'desc' => '"Best tool for…" shortlists that form inside ChatGPT and Perplexity.'],
                ['title' => 'Founders & CMOs', 'desc' => 'Your category is being defined inside AI answers right now. Cede it today and it\'s harder to reclaim.'],
                ['title' => 'Content Teams', 'desc' => 'Work orders with copy-paste assets. No guessing what to write.'],
            ] as $f)
                <div class="rounded-lg border border-slate-200 bg-white p-4">
                    <h3 class="text-sm font-bold text-slate-900">{{ $f['title'] }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FREE RESOURCES --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-10">
            <p class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest mb-2">Free resources</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Learn before you commit</h2>
            <p class="text-sm text-slate-500 mt-2">Everything we know about AI visibility — published, free, no gate.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 max-w-4xl mx-auto">
            <a href="{{ route('audit') }}" class="group rounded-lg border border-slate-200 bg-white p-5 hover:border-brand-200 hover:shadow-md transition-all">
                <div class="w-9 h-9 rounded-lg bg-brand-50 grid place-items-center mb-3">
                    <svg class="w-4.5 h-4.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-brand-700 transition">Free AI Audit</h3>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">See your visibility score, citation sources, and who AI names instead — in 60 seconds.</p>
            </a>
            <a href="{{ route('methodology') }}" class="group rounded-lg border border-slate-200 bg-white p-5 hover:border-brand-200 hover:shadow-md transition-all">
                <div class="w-9 h-9 rounded-lg bg-brand-50 grid place-items-center mb-3">
                    <svg class="w-4.5 h-4.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-brand-700 transition">Published Methodology</h3>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Fixed weights, published formula. We don't quietly change our definitions.</p>
            </a>
            <a href="{{ route('blog') }}" class="group rounded-lg border border-slate-200 bg-white p-5 hover:border-brand-200 hover:shadow-md transition-all">
                <div class="w-9 h-9 rounded-lg bg-brand-50 grid place-items-center mb-3">
                    <svg class="w-4.5 h-4.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-brand-700 transition">Blog & Research</h3>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Field notes on AI visibility. What works, what doesn't, and what the data says.</p>
            </a>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- HOW IT WORKS --}}
{{-- ============================================ --}}
<section class="bg-slate-950">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Start in 3 steps</h2>
            <p class="text-sm text-slate-400 mt-2">Most brands see first improvement within 21 days.</p>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 max-w-4xl mx-auto">
            @foreach([
                ['n' => '01', 'title' => 'Measure', 'desc' => 'Run buyer prompts across ChatGPT, Perplexity, Gemini and Google AI. See your exact visibility score.', 'img' => 'step-measure.png'],
                ['n' => '02', 'title' => 'Diagnose', 'desc' => 'Every cited URL classified: owned, marketplace, community, video. See who\'s eating your lunch.', 'img' => 'step-diagnose.png'],
                ['n' => '03', 'title' => 'Fix', 'desc' => 'Ranked work orders with copy-paste assets. Your team executes, we verify it moved.', 'img' => 'step-fix.png'],
            ] as $step)
                <div class="rounded-lg bg-slate-900 border border-slate-800 overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] bg-slate-800 overflow-hidden">
                        <img src="{{ asset('images/' . $step['img']) }}" alt="{{ $step['title'] }}" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <div class="p-4 flex-1">
                        <span class="text-[10px] font-bold text-brand-400 uppercase tracking-widest">Step {{ $step['n'] }}</span>
                        <h3 class="text-base font-bold text-white mt-0.5">{{ $step['title'] }}</h3>
                        <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- COMPARISON --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Your SEO tool can't see AI. We can.</h2>
            <p class="text-sm text-slate-500 mt-2">SEO and AI visibility are complementary. You need both.</p>
        </div>
        <div class="max-w-2xl mx-auto">
            <div class="rounded-lg border border-slate-200 overflow-hidden">
                <div class="grid grid-cols-3 bg-slate-900 text-white text-[11px]">
                    <div class="px-3 py-2.5 font-semibold">Capability</div>
                    <div class="px-3 py-2.5 font-semibold text-center border-x border-slate-700">SEO Tools</div>
                    <div class="px-3 py-2.5 font-semibold text-center">{{ config('app.name') }}</div>
                </div>
                @foreach([
                    ['Tracks AI answers', false, true], ['Citation classification', false, true], ['AI presence scoring', false, true],
                    ['Multi-engine comparison', false, true], ['Actionable work orders', false, true], ['Competitor AI tracking', false, true],
                    ['Keyword rankings', true, true], ['Backlink analysis', true, false], ['Technical audits', true, false],
                ] as $i => [$label, $seo, $cited])
                    <div class="grid grid-cols-3 {{ $i % 2 === 0 ? 'bg-white' : 'bg-slate-50' }} border-t border-slate-100 text-[11px]">
                        <div class="px-3 py-2 text-slate-700">{{ $label }}</div>
                        <div class="px-3 py-2 text-center border-x border-slate-50">@if($seo)<svg class="w-3.5 h-3.5 text-emerald-500 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>@else<span class="text-slate-300">—</span>@endif</div>
                        <div class="px-3 py-2 text-center">@if($cited)<svg class="w-3.5 h-3.5 text-brand-600 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>@else<span class="text-slate-300">—</span>@endif</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- TESTIMONIALS --}}
{{-- ============================================ --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="text-center mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Teams that acted are already ahead</h2>
        </div>
        <div class="grid sm:grid-cols-3 gap-4 max-w-4xl mx-auto">
            @foreach([
                ['q' => 'Own-domain share went from 6% to 29% in three months. 87% of citations were on marketplace listings we had zero control over.', 'n' => 'Head of Growth', 'c' => 'D2C Skincare Brand', 'r' => '+383% owned citations'],
                ['q' => 'Saves us 20+ hours per month. Clients now specifically ask about AI visibility. We\'re winning pitches because of this.', 'n' => 'Strategy Director', 'c' => 'Digital Marketing Agency', 'r' => '5 new clients won'],
                ['q' => 'The Reddit angle alone drove measurable lift in 6 weeks. If you\'re not tracking AI citations, you\'re flying blind.', 'n' => 'VP Marketing', 'c' => 'E-commerce Platform', 'r' => '+47% AI presence'],
            ] as $t)
                <div class="rounded-lg border border-slate-200 bg-white p-5 flex flex-col">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex gap-0.5">@for($i=0;$i<5;$i++)<svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                        <span class="text-[9px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">{{ $t['r'] }}</span>
                    </div>
                    <blockquote class="text-[12px] text-slate-600 leading-relaxed flex-1">"{{ $t['q'] }}"</blockquote>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <p class="text-[12px] font-semibold text-slate-900">{{ $t['n'] }}</p>
                        <p class="text-[10px] text-slate-500">{{ $t['c'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FAQ --}}
{{-- ============================================ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-14 sm:py-20">
        <div class="max-w-xl mx-auto">
            <div class="text-center mb-8">
                <h2 class="text-xl font-bold text-slate-900">Questions, answered</h2>
            </div>
            <div class="space-y-1.5">
                @foreach([
                    ['q' => 'What exactly is {{ config(\'app.name\') }}?', 'a' => 'An AI-visibility platform that makes your brand findable and citable inside AI answers: ChatGPT, Google AI Overviews, Perplexity and Gemini. It audits your presence, classifies citation sources, and gives your team ranked work orders to fix gaps.'],
                    ['q' => 'How is this different from traditional SEO?', 'a' => 'SEO optimizes for search engine rankings. AI visibility (GEO) optimizes for inclusion in AI-generated answers. AI engines read different sources, cite URLs differently, and weight brand mentions through their own logic. You need both.'],
                    ['q' => 'How long until we see results?', 'a' => 'Most brands see their first citation improvement within 21 days using the action center. Average 47% increase in AI citations within 90 days.'],
                    ['q' => 'Which AI engines do you track?', 'a' => 'ChatGPT (OpenAI Responses API), Perplexity (API), Gemini (Google Search grounding), and Google AI Overviews (SERP provider). All queried programmatically via official APIs.'],
                    ['q' => 'Do I need technical knowledge?', 'a' => 'No. The platform gives you plain-language work orders with copy-paste assets. Your content team, marketplace team, or agency can execute without developer involvement.'],
                ] as $faq)
                    <div class="rounded-lg border border-slate-200" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 text-left">
                            <span class="text-[13px] font-semibold text-slate-900 pr-3">{{ $faq['q'] }}</span>
                            <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-collapse class="px-4 pb-3"><p class="text-[12px] text-slate-600 leading-relaxed">{{ $faq['a'] }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============================================ --}}
{{-- FINAL CTA --}}
{{-- ============================================ --}}
<section class="bg-slate-950 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-brand-600/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
    <div class="relative max-w-6xl mx-auto px-4 py-16 sm:py-20 text-center">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight">Start being the answer today</h2>
        <p class="text-sm sm:text-base text-slate-400 mt-3 max-w-md mx-auto">Run a free audit. See your visibility score, who AI names instead of you, and exactly which sources it reads.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
            <a href="{{ route('audit') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition shadow-lg">
                Run free AI audit <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-slate-700 text-white font-semibold text-sm hover:bg-slate-900 transition">Start free trial</a>
        </div>
        <p class="text-[11px] text-slate-600 mt-4">No credit card · Results in 60 seconds · Cancel anytime</p>
    </div>
</section>

@endsection
