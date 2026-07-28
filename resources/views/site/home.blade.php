@extends('layouts.site')
@section('title', 'Track What AI Says About Your Brand — AI Visibility Platform')
@section('meta_description', 'See which sources ChatGPT, Gemini, Perplexity & Google AI actually read when answering about your category. Free audit in 60 seconds.')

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

{{-- TICKER --}}
<div class="bg-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-4 py-2 flex flex-wrap items-center justify-center gap-x-5 gap-y-0.5 text-[11px]">
        <span class="flex items-center gap-1.5"><span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span><span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-rose-500"></span></span><strong class="text-rose-400">1,247</strong> citations went to competitors in the last hour</span>
        <span class="hidden sm:inline text-slate-700">·</span>
        <span><strong class="text-emerald-400">38</strong> brands improved visibility this week</span>
        <span class="hidden sm:inline text-slate-700">·</span>
        <span><strong class="text-amber-400">72%</strong> of brands have never checked</span>
    </div>
</div>

{{-- HERO --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 pt-12 pb-10 sm:pt-16 sm:pb-14">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200/60 mb-4">
                <span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span><span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-rose-500"></span></span>
                <span class="text-[10px] font-semibold text-rose-700 uppercase tracking-wide">Your competitors are getting cited right now</span>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold text-slate-900 leading-[1.15] tracking-tight">
                Every day AI ignores your brand,<br class="hidden sm:block"> <span class="text-rose-600">your competitors win the customer</span>
            </h1>
            <p class="text-base text-slate-500 mt-3 max-w-lg leading-relaxed">ChatGPT, Gemini and Perplexity answer buyer questions every day. <strong class="text-slate-900">96% of citations land on someone else.</strong> We show you where — and give your team the work order to fix it.</p>
            <div class="flex flex-col sm:flex-row gap-2.5 mt-5">
                <a href="{{ route('audit') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition shadow-sm">See who AI cites instead of you <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg></a>
                <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-200 font-semibold text-sm text-slate-700 hover:bg-slate-50 transition">See pricing</a>
            </div>
            <div class="flex items-center gap-4 mt-3 text-[11px] text-slate-400">
                <span>No credit card</span><span>·</span><span>Results in 60s</span><span>·</span><span>4 engines tracked</span>
            </div>
        </div>

        {{-- Dashboard Image — proper container, no stretch --}}
        <div class="mt-8">
            <div class="rounded-lg border border-slate-200 bg-white shadow-xl shadow-slate-900/5 overflow-hidden">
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

{{-- TRUST BAR --}}
<div class="border-y border-slate-100 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-center gap-x-8 gap-y-2">
        <span class="text-[10px] font-medium text-slate-400 uppercase tracking-widest">Trusted by</span>
        @foreach(['200+ Brands', '45+ Agencies', '12 Enterprises', '8 Countries'] as $t)
            <span class="text-xs font-semibold text-slate-500">{{ $t }}</span>
        @endforeach
    </div>
</div>

{{-- LOSS AVERSION NUMBERS --}}
<section class="bg-rose-50/40 border-b border-rose-100/60">
    <div class="max-w-6xl mx-auto px-4 py-8 sm:py-10">
        <p class="text-center text-[10px] font-semibold text-rose-600 uppercase tracking-widest mb-5">What you're losing right now</p>
        <div class="grid grid-cols-3 gap-4 sm:gap-6 max-w-3xl mx-auto text-center">
            <div>
                <p class="text-2xl sm:text-3xl font-bold text-rose-600 tabular-nums">847</p>
                <p class="text-[11px] sm:text-xs font-medium text-slate-700 mt-1 leading-snug">AI answers/day<br class="hidden sm:block"> where you're missing</p>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-bold text-amber-600">₹12.4L</p>
                <p class="text-[11px] sm:text-xs font-medium text-slate-700 mt-1 leading-snug">Monthly revenue<br class="hidden sm:block"> influenced by AI</p>
            </div>
            <div>
                <p class="text-2xl sm:text-3xl font-bold text-slate-900">3.2×</p>
                <p class="text-[11px] sm:text-xs font-medium text-slate-700 mt-1 leading-snug">More traffic for<br class="hidden sm:block"> high-visibility brands</p>
            </div>
        </div>
    </div>
</section>

{{-- IMPACT STATS --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="text-center mb-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Brands that act now are already winning</h2>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 max-w-4xl mx-auto">
            @foreach([
                ['47%', 'Avg citation increase in 90 days', 'emerald'],
                ['3.2×', 'More AI visibility vs non-tracked', 'brand'],
                ['₹8.6L', 'Avg additional monthly revenue', 'amber'],
                ['21 days', 'To first measurable improvement', 'slate'],
            ] as [$stat, $label, $c])
                <div class="rounded-lg border border-slate-200 bg-white px-4 py-4 text-center">
                    <p class="text-2xl sm:text-3xl font-bold text-{{ $c }}-600">{{ $stat }}</p>
                    <p class="text-[11px] text-slate-500 mt-1 leading-snug">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CITATION GAP (image + text side by side) --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="grid lg:grid-cols-2 gap-8 items-center max-w-5xl mx-auto">
            <div>
                <span class="text-[10px] font-semibold text-rose-600 uppercase tracking-widest">The citation gap</span>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-1.5">Your brand owns just <span class="text-rose-600">4.1%</span> of AI citations</h2>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">Across 226 brands and 265 prompts, only 4.1% of AI citations pointed at the brand's own site. The rest went to Amazon, Reddit, YouTube.</p>
                <div class="mt-4 space-y-1.5">
                    <div class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-rose-500"></div><span class="text-xs text-slate-600">Amazon & Flipkart — 28%</span></div>
                    <div class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-amber-500"></div><span class="text-xs text-slate-600">Reddit discussions — 22%</span></div>
                    <div class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-teal-500"></div><span class="text-xs text-slate-600">YouTube videos — 18%</span></div>
                    <div class="flex items-center gap-2"><div class="w-2 h-2 rounded-full bg-indigo-500"></div><span class="text-xs text-slate-600 font-semibold">Your own website — 4.1%</span></div>
                </div>
                <p class="text-[11px] text-slate-400 mt-3 italic">Your competitors are on these platforms right now.</p>
            </div>
            <div class="flex justify-center">
                <div class="w-full max-w-xs">
                    <img src="{{ asset('images/citation-pie.png') }}" alt="Citation sources: 96% go to third-party platforms" class="w-full h-auto" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="bg-slate-950">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="text-center mb-8">
            <h2 class="text-xl sm:text-2xl font-bold text-white tracking-tight">Start fixing in 3 steps</h2>
            <p class="text-sm text-slate-400 mt-1">Most brands see first improvement within 21 days.</p>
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

{{-- FEATURES --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="text-center mb-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Everything your competitors already have</h2>
            <p class="text-sm text-slate-500 mt-1">200+ brands use these tools to get cited by AI instead of you.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 max-w-4xl mx-auto">
            @foreach([
                ['title' => 'Multi-Engine Tracking', 'desc' => 'ChatGPT, Perplexity, Gemini, Google AI. 4 engines, twice per prompt.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>'],
                ['title' => 'Citation Source Graph', 'desc' => 'See which URLs AI reads for your category, classified by type.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>'],
                ['title' => 'Action Center', 'desc' => 'Ranked work orders with copy-paste assets for each gap.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
                ['title' => 'Competitor Tracking', 'desc' => 'Who AI names instead of you, how often, from where.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'],
                ['title' => 'GA4 Revenue Attribution', 'desc' => 'Revenue from AI-referred visitors. Track the ROI.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>'],
                ['title' => 'White-Label Reports', 'desc' => 'Client-ready PDFs with your branding.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ] as $f)
                <div class="rounded-lg border border-slate-200 bg-white p-3.5 flex gap-3 items-start hover:border-brand-200 transition">
                    <div class="w-8 h-8 rounded-md bg-brand-50 grid place-items-center shrink-0 mt-0.5"><svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $f['icon'] !!}</svg></div>
                    <div class="min-w-0"><h3 class="font-semibold text-slate-900 text-[13px]">{{ $f['title'] }}</h3><p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">{{ $f['desc'] }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ACTION CENTER --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="grid lg:grid-cols-2 gap-8 items-center max-w-5xl mx-auto">
            <div>
                <span class="text-[10px] font-semibold text-brand-600 uppercase tracking-widest">Action Center</span>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight mt-1.5">Stop guessing. Start executing.</h2>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">Every gap becomes a ranked work order. Copy-paste assets included. Average brand completes 12 actions in month 1.</p>
                <div class="mt-4 space-y-2">
                    @foreach([
                        ['Rewrite Amazon listing for "best face serum"', 'High', '+8'],
                        ['Create Reddit post: skincare routine thread', 'High', '+12'],
                        ['YouTube video brief: ingredient comparison', 'Med', '+6'],
                    ] as [$action, $pri, $impact])
                        <div class="flex items-center gap-2.5 bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded {{ $pri === 'High' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">{{ $pri }}</span>
                            <span class="text-[11px] text-slate-700 flex-1 truncate">{{ $action }}</span>
                            <span class="text-[10px] text-emerald-600 font-semibold whitespace-nowrap">+{{ $impact }} citations</span>
                        </div>
                    @endforeach
                </div>
                <p class="text-[11px] text-rose-600 font-medium mt-3">Every week you delay = ~30 citations going to competitors.</p>
            </div>
            <div class="flex justify-center">
                <div class="w-full max-w-sm rounded-lg border border-slate-200 bg-white shadow-lg shadow-slate-900/5 overflow-hidden">
                    <div class="aspect-[4/3] bg-slate-50">
                        <img src="{{ asset('images/action-preview.png') }}" alt="Action center preview" class="w-full h-full object-cover object-top" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- COMPARISON --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="text-center mb-6">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Your SEO tool can't see AI. We can.</h2>
        </div>
        <div class="max-w-2xl mx-auto">
            <div class="rounded-lg border border-slate-200 overflow-hidden">
                <div class="grid grid-cols-3 bg-slate-900 text-white text-[11px]">
                    <div class="px-3 py-2 font-semibold">Capability</div>
                    <div class="px-3 py-2 font-semibold text-center border-x border-slate-700">SEO Tools</div>
                    <div class="px-3 py-2 font-semibold text-center">{{ config('app.name') }}</div>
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

{{-- METHODOLOGY CALLOUT --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 pb-10 sm:pb-14">
        <div class="max-w-3xl mx-auto rounded-lg bg-slate-900 p-6 sm:p-8 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-brand-600/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <h2 class="text-lg sm:text-xl font-bold text-white">A 300,000-domain study found <em>no</em> correlation between llms.txt and being cited</h2>
                <p class="text-slate-400 mt-1.5 text-sm">Half the market sells llms.txt as the fix. We publish what actually works.</p>
                <a href="{{ route('methodology') }}" class="inline-flex items-center gap-1 px-4 py-2 mt-4 rounded-lg bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition">Read methodology <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></a>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS --}}
<section class="bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="text-center mb-6">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Teams that acted are already ahead</h2>
        </div>
        <div class="grid sm:grid-cols-3 gap-3 max-w-4xl mx-auto">
            @foreach([
                ['q' => 'Own-domain share went from 6% to 29% in three months. 87% of citations were on marketplace listings we had zero control over.', 'n' => 'Head of Growth', 'c' => 'D2C Skincare', 'r' => '+383%'],
                ['q' => 'Saves us 20+ hours per month. Clients now specifically ask about AI visibility. We\'re winning pitches because of this.', 'n' => 'Strategy Director', 'c' => 'Digital Agency', 'r' => '5 clients'],
                ['q' => 'The Reddit angle alone drove measurable lift in 6 weeks. If you\'re not tracking AI citations, you\'re flying blind.', 'n' => 'VP Marketing', 'c' => 'E-commerce', 'r' => '+47%'],
            ] as $t)
                <div class="rounded-lg border border-slate-200 bg-white p-4 flex flex-col">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex gap-0.5">@for($i=0;$i<5;$i++)<svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700">{{ $t['r'] }}</span>
                    </div>
                    <blockquote class="text-[12px] text-slate-600 leading-relaxed flex-1">"{{ $t['q'] }}"</blockquote>
                    <div class="mt-3 pt-2.5 border-t border-slate-100">
                        <p class="text-[12px] font-semibold text-slate-900">{{ $t['n'] }}</p>
                        <p class="text-[10px] text-slate-500">{{ $t['c'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="max-w-xl mx-auto">
            <div class="text-center mb-6">
                <h2 class="text-lg font-bold text-slate-900">Common questions</h2>
            </div>
            <div class="space-y-1.5">
                @foreach([
                    ['q' => 'What is AI visibility?', 'a' => 'How often your brand appears when AI assistants answer buyer questions. 72% of brands have never checked — and they\'re losing customers.'],
                    ['q' => 'How does the free audit work?', 'a' => 'Enter brand + website. We run prompts across 4 AI engines. Score + competitors in 60 seconds.'],
                    ['q' => 'Which engines do you track?', 'a' => 'ChatGPT, Perplexity, Gemini, Google AI Overviews. All via official APIs.'],
                    ['q' => 'How fast will I see results?', 'a' => 'First improvement within 21 days. Average 47% citation increase in 90 days.'],
                    ['q' => 'Is this replacing SEO?', 'a' => 'No. SEO and AI visibility are complementary. You need both.'],
                ] as $faq)
                    <div class="rounded-lg border border-slate-200" x-data="{ open: false }">
                        <button @click="open = !open" class="w-full flex items-center justify-between px-3.5 py-2.5 text-left">
                            <span class="text-[13px] font-semibold text-slate-900 pr-3">{{ $faq['q'] }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-collapse class="px-3.5 pb-2.5"><p class="text-[12px] text-slate-600 leading-relaxed">{{ $faq['a'] }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- FINAL CTA --}}
<section class="bg-slate-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-rose-900/10 via-transparent to-transparent"></div>
    <div class="relative max-w-6xl mx-auto px-4 py-12 sm:py-16 text-center">
        <p class="text-[10px] font-semibold text-rose-400 uppercase tracking-widest mb-2">Don't let your competitors get further ahead</p>
        <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Every day you wait, your competitors get cited instead</h2>
        <p class="text-sm text-slate-400 mt-2 max-w-md mx-auto"><strong class="text-white">1,247 AI citations</strong> went to brands in your category in the last hour. How many were yours?</p>
        <div class="flex flex-col sm:flex-row gap-2.5 justify-center mt-5">
            <a href="{{ route('audit') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition shadow-lg">Run free audit — 60 seconds <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg></a>
            <a href="{{ route('pricing') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-700 text-white font-semibold text-sm hover:bg-slate-900 transition">View pricing</a>
        </div>
        <p class="text-[10px] text-slate-600 mt-3">No credit card · Cancel anytime · Setup in 5 min</p>
    </div>
</section>

{{-- BLOG --}}
@if($posts->count())
<section class="bg-white">
    <div class="max-w-6xl mx-auto px-4 py-10 sm:py-14">
        <div class="flex items-end justify-between mb-5">
            <h2 class="text-lg font-bold text-slate-900">Latest insights</h2>
            <a href="{{ route('blog') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">All articles →</a>
        </div>
        <div class="grid sm:grid-cols-3 gap-3">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="group rounded-lg border border-slate-200 p-4 hover:border-brand-200 transition">
                    @if($post->category)<span class="text-[9px] font-semibold text-brand-600 uppercase tracking-wider">{{ $post->category->name }}</span>@endif
                    <h3 class="font-semibold text-slate-900 mt-1 text-[13px] leading-snug group-hover:text-brand-700 transition">{{ $post->title }}</h3>
                    <p class="text-[11px] text-slate-500 mt-1 line-clamp-2">{{ $post->summary() }}</p>
                    <p class="text-[10px] text-slate-400 mt-2">{{ $post->published_at?->format('d M Y') }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
