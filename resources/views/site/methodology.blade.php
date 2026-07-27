@extends('layouts.site')
@section('title', 'Methodology')
@section('meta_description', 'Exactly how we measure AI visibility: prompt sampling, scoring weights, citation classification and known limitations.')

@section('body')
<article class="px-4 py-12 max-w-3xl mx-auto prose-slate">
    <h1 class="text-3xl font-bold text-slate-900">Methodology</h1>
    <p class="text-slate-600 mt-3 leading-relaxed">
        We publish our method in full. A visibility score whose definition quietly changes is worthless,
        so these weights are fixed and public.
    </p>

    <h2 class="text-xl font-semibold text-slate-900 mt-10">The score</h2>
    <div class="rounded-xl bg-slate-900 text-slate-100 p-4 mt-3 font-mono text-sm overflow-x-auto">
AIV = 100 × ( 0.35 · PresenceRate<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+ 0.30 · PositionWeightedSoV<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+ 0.20 · CitationShare<br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+ 0.15 · SentimentIndex )
    </div>

    <h2 class="text-xl font-semibold text-slate-900 mt-8">Definitions</h2>
    <dl class="mt-3 space-y-3 text-slate-700">
        <div><dt class="font-medium text-slate-900">Presence Rate</dt><dd class="text-sm">Runs naming the brand ÷ total runs × 100.</dd></div>
        <div><dt class="font-medium text-slate-900">Share of Voice</dt><dd class="text-sm">Brand mentions ÷ all brand mentions in the same runs × 100.</dd></div>
        <div><dt class="font-medium text-slate-900">Position-weighted SoV</dt><dd class="text-sm">Σ 1/log₂(position+1) for the brand ÷ the same sum for all brands. Being named first matters far more than being named ninth.</dd></div>
        <div><dt class="font-medium text-slate-900">Citation Share</dt><dd class="text-sm">Citations to brand-controlled domains ÷ total citations × 100.</dd></div>
        <div><dt class="font-medium text-slate-900">Sentiment Index</dt><dd class="text-sm">Positive = 100, neutral = 50, negative = 0, averaged over brand mentions. Every score stores the matched terms so it is auditable.</dd></div>
    </dl>

    <h2 class="text-xl font-semibold text-slate-900 mt-8">Sampling</h2>
    <ul class="mt-3 space-y-2 text-slate-700 text-sm list-disc list-inside">
        <li>Every prompt runs at least twice per engine, and results are averaged.</li>
        <li>We report directional trends over four weeks or more, never day-to-day noise.</li>
        <li>Median is used for position, not mean — a single outlier should not move the number.</li>
        <li>Competitors are measured from the identical runs, so comparisons are like-for-like.</li>
    </ul>

    <h2 class="text-xl font-semibold text-slate-900 mt-8">Where the data comes from</h2>
    <p class="text-slate-700 text-sm mt-3 leading-relaxed">
        We query engines programmatically: the OpenAI Responses API with web search for the ChatGPT surface,
        the Perplexity API, Gemini with Google Search grounding, and a SERP provider for Google AI Overviews.
        <strong>We do not scrape the consumer chat interfaces.</strong> This approximates what a user sees rather
        than reproducing it exactly, and we would rather say so than imply a fidelity we don't have.
    </p>

    <h2 class="text-xl font-semibold text-slate-900 mt-8">Citation classification</h2>
    <p class="text-slate-700 text-sm mt-3 leading-relaxed">
        Every cited URL is bucketed as owned, marketplace, community, video, review, editorial, directory or other,
        using an India-weighted domain map — amazon.in, Nykaa, Flipkart, Myntra, Reddit, YouTube and the rest.
        Buckets you can realistically act on within 30–60 days are flagged as influenceable.
    </p>

    <h2 class="text-xl font-semibold text-slate-900 mt-8">Known limitations</h2>
    <ul class="mt-3 space-y-2 text-slate-700 text-sm list-disc list-inside">
        <li>AI answers are non-deterministic. Two identical prompts can return different brands.</li>
        <li>Personalisation, location and account history affect real user answers in ways no tool can fully replicate.</li>
        <li>Model updates can shift results overnight, independent of anything you did.</li>
        <li>Sentiment analysis is rubric-based and will occasionally misread sarcasm or nuance.</li>
    </ul>
</article>
@endsection
