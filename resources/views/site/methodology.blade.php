@extends('layouts.site')
@section('title', 'Methodology — How We Measure AI Visibility')
@section('meta_description', 'Exactly how we measure AI visibility: prompt sampling, scoring weights, citation classification and known limitations. Fully transparent, published methodology.')

@section('body')
<article class="px-4 py-12 sm:py-16">
    <div class="max-w-3xl mx-auto">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-8" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-slate-600 transition-colors">Home</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-600">Methodology</span>
        </nav>

        <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">Methodology</span>
        <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">How we measure AI visibility</h1>
        <p class="text-lg text-slate-500 mt-4 leading-relaxed">
            We publish our method in full. A visibility score whose definition quietly changes is worthless,
            so these weights are fixed and public.
        </p>

        {{-- Score Formula --}}
        <div class="mt-12">
            <h2 class="text-xl font-bold text-slate-900">The score</h2>
            <div class="rounded-xl bg-slate-900 text-slate-100 p-5 mt-4 font-mono text-sm overflow-x-auto leading-relaxed">
AIV = 100 × ( 0.35 · PresenceRate
        + 0.30 · PositionWeightedSoV
        + 0.20 · CitationShare
        + 0.15 · SentimentIndex )
            </div>
        </div>

        {{-- Definitions --}}
        <div class="mt-12">
            <h2 class="text-xl font-bold text-slate-900">Definitions</h2>
            <div class="mt-4 space-y-4">
                @php
                    $defs = [
                        ['Presence Rate', 'Runs naming the brand ÷ total runs × 100.'],
                        ['Share of Voice', 'Brand mentions ÷ all brand mentions in the same runs × 100.'],
                        ['Position-weighted SoV', 'Σ 1/log₂(position+1) for the brand ÷ the same sum for all brands. Being named first matters far more than being named ninth.'],
                        ['Citation Share', 'Citations to brand-controlled domains ÷ total citations × 100.'],
                        ['Sentiment Index', 'Positive = 100, neutral = 50, negative = 0, averaged over brand mentions. Every score stores the matched terms so it is auditable.'],
                    ];
                @endphp
                @foreach($defs as [$term, $def])
                    <div class="rounded-lg bg-slate-50 border border-slate-100 p-4">
                        <dt class="font-semibold text-slate-900 text-sm">{{ $term }}</dt>
                        <dd class="text-sm text-slate-600 mt-1 leading-relaxed">{{ $def }}</dd>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Sampling --}}
        <div class="mt-12">
            <h2 class="text-xl font-bold text-slate-900">Sampling</h2>
            <ul class="mt-4 space-y-3">
                @foreach([
                    'Every prompt runs at least twice per engine, and results are averaged.',
                    'We report directional trends over four weeks or more, never day-to-day noise.',
                    'Median is used for position, not mean — a single outlier should not move the number.',
                    'Competitors are measured from the identical runs, so comparisons are like-for-like.',
                ] as $item)
                    <li class="flex gap-3 text-sm text-slate-600">
                        <svg class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span class="leading-relaxed">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Data Sources --}}
        <div class="mt-12">
            <h2 class="text-xl font-bold text-slate-900">Where the data comes from</h2>
            <p class="text-sm text-slate-600 mt-4 leading-relaxed">
                We query engines programmatically: the OpenAI Responses API with web search for the ChatGPT surface,
                the Perplexity API, Gemini with Google Search grounding, and a SERP provider for Google AI Overviews.
                <strong class="text-slate-900">We do not scrape the consumer chat interfaces.</strong> This approximates what a user sees rather
                than reproducing it exactly, and we would rather say so than imply a fidelity we don't have.
            </p>
        </div>

        {{-- Citation Classification --}}
        <div class="mt-12">
            <h2 class="text-xl font-bold text-slate-900">Citation classification</h2>
            <p class="text-sm text-slate-600 mt-4 leading-relaxed">
                Every cited URL is bucketed as owned, marketplace, community, video, review, editorial, directory or other,
                using an India-weighted domain map — amazon.in, Nykaa, Flipkart, Myntra, Reddit, YouTube and the rest.
                Buckets you can realistically act on within 30–60 days are flagged as influenceable.
            </p>
        </div>

        {{-- Known Limitations --}}
        <div class="mt-12">
            <h2 class="text-xl font-bold text-slate-900">Known limitations</h2>
            <ul class="mt-4 space-y-3">
                @foreach([
                    'AI answers are non-deterministic. Two identical prompts can return different brands.',
                    'Personalisation, location and account history affect real user answers in ways no tool can fully replicate.',
                    'Model updates can shift results overnight, independent of anything you did.',
                    'Sentiment analysis is rubric-based and will occasionally misread sarcasm or nuance.',
                ] as $item)
                    <li class="flex gap-3 text-sm text-slate-600">
                        <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span class="leading-relaxed">{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- CTA --}}
        <div class="mt-16 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 p-8 text-center">
            <h2 class="text-xl font-bold text-white">See your own score</h2>
            <p class="text-slate-300 text-sm mt-2">Run a free audit to see how AI engines treat your brand right now.</p>
            <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 mt-5 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">
                Run free audit
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>
    </div>
</article>
@endsection
