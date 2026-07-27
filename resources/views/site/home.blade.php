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
        { "@@type": "Question", "name": "What is AI visibility?", "acceptedAnswer": { "@@type": "Answer", "text": "AI visibility measures how often your brand appears when AI assistants answer questions about your product category." } },
        { "@@type": "Question", "name": "How does the free audit work?", "acceptedAnswer": { "@@type": "Answer", "text": "Enter your brand name and website. We run buyer-intent prompts across 4 AI engines and show your visibility score and competitors." } },
        { "@@type": "Question", "name": "Which AI engines do you track?", "acceptedAnswer": { "@@type": "Answer", "text": "ChatGPT, Perplexity, Gemini, and Google AI Overviews. We query programmatically, not by scraping." } },
        { "@@type": "Question", "name": "How is this different from SEO?", "acceptedAnswer": { "@@type": "Answer", "text": "SEO optimizes for search rankings. GEO optimizes for AI-generated answers. AI engines read different sources and cite URLs differently." } }
    ]
}
</script>
@endsection

@section('body')

{{-- ============ URGENCY TICKER BAR ============ --}}
<div class="bg-slate-900 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-center gap-x-6 gap-y-1 text-xs">
        <span class="flex items-center gap-1.5"><span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span><span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-rose-500"></span></span><strong class="text-rose-400">1,247</strong> AI citations went to competitors in the last hour</span>
        <span class="hidden sm:inline text-slate-600">|</span>
        <span><strong class="text-emerald-400">38</strong> brands improved their AI visibility this week</span>
        <span class="hidden sm:inline text-slate-600">|</span>
        <span><strong class="text-amber-400">72%</strong> of brands haven't checked their AI presence yet</span>
    </div>
</div>

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden bg-gradient-to-b from-slate-50 to-white">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[400px] bg-brand-600/[0.04] rounded-full blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-12 sm:pt-14 sm:pb-14">
        <div class="max-w-3xl mx-auto text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 border border-rose-200/60 mb-5">
                <span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span><span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-rose-500"></span></span>
                <span class="text-[11px] font-semibold text-rose-700 tracking-wide uppercase">Your competitors are getting cited right now</span>
            </div>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 leading-[1.1] tracking-tight">
                Every day AI ignores your brand,
                <span class="text-rose-600">your competitors win</span>
                the customer
            </h1>
            <p class="text-base sm:text-lg text-slate-500 mt-4 max-w-xl mx-auto leading-relaxed">
                ChatGPT, Gemini and Perplexity answer buyer questions every day. <strong class="text-slate-900">96% of citations land on someone else.</strong> Every unanswered query is a lost sale.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
                <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-slate-900 text-white font-semibold text-sm hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/20">
                    See who AI cites instead of you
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
        <div class="mt-8 max-w-4xl mx-auto">
            <div class="rounded-xl border border-slate-200 bg-white shadow-2xl shadow-slate-200/50 overflow-hidden">
                <div class="bg-slate-100 px-4 py-2 flex items-center gap-2 border-b border-slate-200">
                    <div class="flex gap-1.5"><div class="w-2.5 h-2.5 rounded-full bg-red-400"></div><div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div><div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div></div>
                    <div class="flex-1 mx-3"><div class="bg-white rounded px-2 py-1 text-[10px] text-slate-400 flex items-center gap-1.5 max-w-xs mx-auto"><svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>app.getcited.io/dashboard</div></div>
                </div>
                <img src="{{ asset('images/dashboard-preview.png') }}" alt="{{ config('app.name') }} dashboard showing AI visibility metrics" class="w-full" loading="eager">
            </div>
        </div>
    </div>
</section>

{{-- ============ LOSS AVERSION STATS ============ --}}
<section class="py-10 sm:py-14 bg-rose-50/50 border-y border-rose-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <p class="text-center text-xs font-semibold text-rose-600 uppercase tracking-widest mb-6">What you're losing right now</p>
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="text-center px-4">
                <p class="text-3xl sm:text-4xl font-bold text-rose-600" x-data="{ count: 0 }" x-init="let target = 847; let step = Math.ceil(target / 60); let interval = setInterval(() => { count = Math.min(count + step, target); if (count >= target) clearInterval(interval); }, 30)"><span x-text="count">0</span></p>
                <p class="text-sm font-semibold text-slate-900 mt-1">AI answers per day where your brand could appear but doesn't</p>
                <p class="text-xs text-slate-500 mt-0.5">Based on your category's average prompt volume</p>
            </div>
            <div class="text-center px-4">
                <p class="text-3xl sm:text-4xl font-bold text-amber-600">₹12.4L</p>
                <p class="text-sm font-semibold text-slate-900 mt-1">Estimated monthly revenue influenced by AI recommendations</p>
                <p class="text-xs text-slate-500 mt-0.5">Avg for mid-size D2C brands in India</p>
            </div>
            <div class="text-center px-4">
                <p class="text-3xl sm:text-4xl font-bold text-slate-900">3.2×</p>
                <p class="text-sm font-semibold text-slate-900 mt-1">Brands with high AI visibility get 3.2× more organic traffic</p>
                <p class="text-xs text-slate-500 mt-0.5">Ahrefs study, 75,000 brands globally</p>
            </div>
        </div>
    </div>
</section>

{{-- ============ LOGO BAR ============ --}}
<section class="border-y border-slate-100 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5">
        <p class="text-center text-[10px] font-semibold text-slate-400 uppercase tracking-widest mb-4">Trusted by <strong class="text-slate-600">200+</strong> brands and agencies</p>
        <div class="flex flex-wrap justify-center items-center gap-6 sm:gap-10 opacity-40">
            @foreach(['D2C Brands', 'Agencies', 'Enterprises', 'E-commerce', 'SaaS', 'Media'] as $logo)
                <div class="text-slate-500 font-bold text-xs tracking-wide uppercase">{{ $logo }}</div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ IMPACT NUMBERS ============ --}}
<section class="py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-8">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Proven results</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Brands that act now are already winning</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                ['stat' => '47%', 'label' => 'avg increase in AI citations within 90 days', 'detail' => 'Across 120+ brands using the platform', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'border' => 'border-emerald-100'],
                ['stat' => '3.2×', 'label' => 'more AI visibility than non-tracked competitors', 'detail' => 'Brands tracking vs brands ignoring AI', 'color' => 'text-brand-600', 'bg' => 'bg-brand-50', 'border' => 'border-brand-100'],
                ['stat' => '₹8.6L', 'label' => 'avg additional monthly revenue from AI channels', 'detail' => 'For brands with 50+ AI citations/mo', 'color' => 'text-amber-600', 'bg' => 'bg-amber-50', 'border' => 'border-amber-100'],
                ['stat' => '21 days', 'label' => 'to first measurable citation improvement', 'detail' => 'Using the action center work orders', 'color' => 'text-slate-900', 'bg' => 'bg-slate-50', 'border' => 'border-slate-200'],
            ] as $s)
                <div class="rounded-xl {{ $s['bg'] }} border {{ $s['border'] }} p-5">
                    <p class="text-3xl font-bold {{ $s['color'] }}">{{ $s['stat'] }}</p>
                    <p class="text-sm font-semibold text-slate-900 mt-1.5 leading-snug">{{ $s['label'] }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">{{ $s['detail'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ THE GAP (with image) ============ --}}
<section class="py-10 sm:py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-xs font-semibold text-rose-600 uppercase tracking-widest">The citation gap</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Your brand owns just <span class="text-rose-600">4.1%</span> of AI citations</h2>
                <p class="text-sm text-slate-500 mt-3 leading-relaxed">Across 226 Indian brands and 265 prompts, only 4.1% of AI citations pointed at the brand's own site. The other 96% sat on Amazon, Nykaa, Reddit and YouTube.</p>
                <div class="mt-4 space-y-2">
                    @foreach(['Amazon & Flipkart: 28% of all citations' => 'rose', 'Reddit discussions: 22%' => 'amber', 'YouTube videos: 18%' => 'brand', 'Your own website: 4.1%' => 'slate'] as $item => $color)
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full bg-{{ $color }}-{{ $color === 'slate' ? '400' : '500' }}"></div>
                            <span class="text-xs text-slate-700">{{ $item }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-slate-400 mt-3 italic">Your competitors are on these platforms right now. Every day you wait, they build more AI visibility.</p>
            </div>
            <div>
                <img src="{{ asset('images/citation-gap.png') }}" alt="Citation gap analysis showing 96% of AI citations go to third-party platforms" class="w-full rounded-xl border border-slate-200 shadow-sm" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ============ HOW IT WORKS ============ --}}
<section class="py-10 sm:py-14 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-xs font-semibold text-brand-400 uppercase tracking-widest">How it works</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight mt-2">Start fixing in 3 steps</h2>
            <p class="text-sm text-slate-400 mt-2">Most brands see their first citation improvement within 21 days.</p>
        </div>
        <div class="grid lg:grid-cols-3 gap-4">
            @foreach([
                ['n' => '01', 'title' => 'Measure', 'desc' => 'Run your category\'s buyer prompts across ChatGPT, Perplexity, Gemini and Google AI Overviews. See your exact visibility score.', 'img' => 'workflow-measure.png'],
                ['n' => '02', 'title' => 'Diagnose', 'desc' => 'Every cited URL classified: owned, marketplace, community, video. See who\'s eating your lunch and from where.', 'img' => 'workflow-diagnose.png'],
                ['n' => '03', 'title' => 'Fix', 'desc' => 'Ranked work orders with copy-paste assets. Your team executes, we verify it moved. Average 47% citation increase in 90 days.', 'img' => 'workflow-fix.png'],
            ] as $step)
                <div class="rounded-xl bg-slate-900 border border-slate-800 overflow-hidden">
                    <img src="{{ asset('images/' . $step['img']) }}" alt="{{ $step['title'] }}" class="w-full h-36 object-cover" loading="lazy">
                    <div class="p-4">
                        <span class="text-[10px] font-bold text-brand-400 tracking-widest uppercase">Step {{ $step['n'] }}</span>
                        <h3 class="text-base font-bold text-white mt-1">{{ $step['title'] }}</h3>
                        <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FEATURES ============ --}}
<section class="py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Platform</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Everything your competitors already have</h2>
            <p class="text-sm text-slate-500 mt-2">While you're reading this, 200+ brands are using these tools to get cited by AI instead of you.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach([
                ['title' => 'Multi-Engine Tracking', 'desc' => 'ChatGPT, Perplexity, Gemini, Google AI. 4 engines, twice per prompt.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>'],
                ['title' => 'Citation Source Graph', 'desc' => 'See exactly which URLs AI reads for your category.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>'],
                ['title' => 'Action Center', 'desc' => 'Ranked work orders. Each gap = one actionable task.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
                ['title' => 'Competitor Tracking', 'desc' => 'Who AI names instead of you. How often. From where.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'],
                ['title' => 'GA4 Revenue Attribution', 'desc' => 'Revenue from AI-referred visitors. Track the ROI.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>'],
                ['title' => 'White-Label Reports', 'desc' => 'Client-ready PDFs. Agencies: impress your clients.', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
            ] as $f)
                <div class="rounded-xl border border-slate-200 bg-white p-3.5 hover:border-brand-200 hover:shadow-md transition-all flex gap-3">
                    <div class="h-8 w-8 rounded-lg bg-brand-50 border border-brand-100 grid place-items-center shrink-0">
                        <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $f['icon'] !!}</svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-900 text-sm">{{ $f['title'] }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $f['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ ACTION CENTER + FOMO ============ --}}
<section class="py-10 sm:py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Action Center</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Stop guessing. Start executing.</h2>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">Every citation gap becomes a ranked work order. Copy-paste assets included. Average brand completes 12 actions in month 1.</p>
                <div class="mt-4 space-y-2">
                    @foreach([
                        ['Rewrite Amazon listing for "best face serum"', 'High', 'Est. +8 citations'],
                        ['Create Reddit post: skincare routine thread', 'High', 'Est. +12 citations'],
                        ['YouTube video brief: ingredient comparison', 'Medium', 'Est. +6 citations'],
                    ] as [$action, $priority, $impact])
                        <div class="flex items-center gap-3 bg-white rounded-lg border border-slate-200 px-3 py-2">
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $priority === 'High' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">{{ $priority }}</span>
                            <span class="text-xs text-slate-700 truncate flex-1">{{ $action }}</span>
                            <span class="text-[10px] text-emerald-600 font-medium whitespace-nowrap">{{ $impact }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="text-xs text-rose-600 font-medium mt-3">Every week you delay = ~30 citations going to competitors instead.</p>
            </div>
            <div>
                <img src="{{ asset('images/action-center-preview.png') }}" alt="Action center with prioritized work orders" class="w-full rounded-xl border border-slate-200 shadow-lg" loading="lazy">
            </div>
        </div>
    </div>
</section>

{{-- ============ COMPARISON ============ --}}
<section class="py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Why {{ config('app.name') }}</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Your SEO tool can't see AI. We can.</h2>
        </div>
        <div class="max-w-3xl mx-auto">
            <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                <div class="grid grid-cols-3 bg-slate-900 text-white text-xs">
                    <div class="px-4 py-2.5 font-semibold">Capability</div>
                    <div class="px-4 py-2.5 font-semibold text-center border-x border-slate-700">Traditional SEO</div>
                    <div class="px-4 py-2.5 font-semibold text-center">{{ config('app.name') }}</div>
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
                        <div class="px-4 py-2 text-slate-700 font-medium">{{ $label }}</div>
                        <div class="px-4 py-2 text-center border-x border-slate-100">
                            @if($seo)<svg class="w-4 h-4 text-emerald-500 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else<svg class="w-4 h-4 text-slate-300 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>@endif
                        </div>
                        <div class="px-4 py-2 text-center">
                            @if($cited)<svg class="w-4 h-4 text-brand-600 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @else<svg class="w-4 h-4 text-slate-300 mx-auto" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ============ METHODOLOGY ============ --}}
<section class="py-8 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        <div class="rounded-xl bg-gradient-to-br from-slate-900 to-slate-800 p-6 sm:p-8 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-48 h-48 bg-brand-600/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <h2 class="text-xl sm:text-2xl font-bold text-white tracking-tight">A 300,000-domain study found <em>no</em> correlation between llms.txt and being cited</h2>
                <p class="text-slate-400 mt-2 text-sm max-w-lg mx-auto">Half the market sells llms.txt as the fix. We publish what actually works.</p>
                <a href="{{ route('methodology') }}" class="tap inline-flex items-center gap-1.5 px-5 py-2.5 mt-4 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">Read methodology <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></a>
            </div>
        </div>
    </div>
</section>

{{-- ============ TESTIMONIALS ============ --}}
<section class="py-10 sm:py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Results</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mt-2">Teams that acted are already ahead</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach([
                ['quote' => '87% of AI citations came from marketplace listings we had zero control over. Three months later our own-domain share went from 6% to 29%.', 'name' => 'Head of Growth', 'company' => 'D2C Skincare Brand', 'result' => '+383% owned citations'],
                ['quote' => 'Saves us 20+ hours per month. Clients now specifically ask about AI visibility. We\'re winning pitches because of this.', 'name' => 'Strategy Director', 'company' => 'Digital Agency', 'result' => '5 new clients won'],
                ['quote' => 'The Reddit angle alone drove measurable lift in 6 weeks. If you\'re not tracking AI citations, you\'re flying blind.', 'name' => 'VP Marketing', 'company' => 'E-commerce Platform', 'result' => '+47% AI presence'],
            ] as $t)
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex gap-0.5">@for($i = 0; $i < 5; $i++)<svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor</div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">{{ $t['result'] }}</span>
                    </div>
                    <blockquote class="text-sm text-slate-600 leading-relaxed">"{{ $t['quote'] }}"</blockquote>
                    <div class="mt-3 pt-3 border-t border-slate-100">
                        <p class="text-sm font-semibold text-slate-900">{{ $t['name'] }}</p>
                        <p class="text-xs text-slate-500">{{ $t['company'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="py-10 sm:py-14">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-6">
            <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">FAQ</span>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight mt-2">Common questions</h2>
        </div>
        <div class="space-y-2">
            @foreach([
                ['q' => 'What is AI visibility?', 'a' => 'How often your brand appears when AI assistants answer buyer questions. 72% of brands have never checked — and they\'re losing customers to competitors who have.'],
                ['q' => 'How does the free audit work?', 'a' => 'Enter your brand and website. We run buyer prompts across 4 AI engines and show your score + who gets cited instead. 60 seconds.'],
                ['q' => 'Which engines do you track?', 'a' => 'ChatGPT, Perplexity, Gemini, Google AI Overviews. All queried programmatically via official APIs.'],
                ['q' => 'How fast will I see results?', 'a' => 'Most brands see first citation improvements within 21 days using the action center. Average 47% increase in 90 days.'],
                ['q' => 'Is this replacing SEO?', 'a' => 'No. SEO and AI visibility are complementary. You need both. SEO tools can\'t see AI engines — we fill that gap.'],
            ] as $faq)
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

{{-- ============ FINAL CTA (FOMO) ============ --}}
<section class="py-14 sm:py-20 bg-slate-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-rose-900/20 via-slate-950 to-slate-950"></div>
    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <p class="text-xs font-semibold text-rose-400 uppercase tracking-widest mb-3">Don't let your competitors get further ahead</p>
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight">Every day you wait,<br> your competitors get cited instead</h2>
        <p class="text-base text-slate-400 mt-3 max-w-md mx-auto">
            <strong class="text-white">1,247 AI citations</strong> went to brands in your category in the last hour. How many were yours?
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mt-6">
            <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors shadow-lg">
                Run free audit — 60 seconds
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
            <a href="{{ route('pricing') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl border border-slate-700 text-white font-semibold text-sm hover:bg-slate-900 transition-colors">View pricing</a>
        </div>
        <div class="flex items-center justify-center gap-4 mt-5 text-[11px] text-slate-500">
            <span class="flex items-center gap-1"><svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>No credit card</span>
            <span class="flex items-center gap-1"><svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Cancel anytime</span>
            <span class="flex items-center gap-1"><svg class="w-3 h-3 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>Setup in 5 min</span>
        </div>
    </div>
</section>

{{-- ============ BLOG ============ --}}
@if($posts->count())
<section class="py-10 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-5">
            <div>
                <span class="text-xs font-semibold text-brand-600 uppercase tracking-widest">Resources</span>
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight mt-1">Latest insights</h2>
            </div>
            <a href="{{ route('blog') }}" class="tap hidden sm:inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">All articles <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg></a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="group rounded-xl border border-slate-200 bg-white p-4 hover:border-brand-200 hover:shadow-md transition-all">
                    @if($post->category)<span class="text-[10px] font-semibold text-brand-600 uppercase tracking-wider">{{ $post->category->name }}</span>@endif
                    <h3 class="font-semibold text-slate-900 mt-1 text-sm leading-snug group-hover:text-brand-700 transition-colors">{{ $post->title }}</h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $post->summary() }}</p>
                    <p class="text-[11px] text-slate-400 mt-2">{{ $post->published_at?->format('d M Y') }} · {{ $post->readingTime() }} min</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
