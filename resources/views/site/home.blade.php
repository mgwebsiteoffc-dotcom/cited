@extends('layouts.site')
@section('title', 'Your brand is invisible in AI answers')

@section('body')
<section class="px-4 pt-12 pb-14 sm:pt-20 sm:pb-20">
    <div class="max-w-4xl mx-auto text-center">
        <span class="inline-block text-xs font-medium bg-brand-50 text-brand-700 px-3 py-1 rounded-full mb-5">
            Built for Indian D2C brands and agencies
        </span>
        <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 leading-tight tracking-tight">
            AI cites your category<br class="hidden sm:block"> from everywhere except your website
        </h1>
        <p class="text-base sm:text-lg text-slate-600 mt-5 max-w-2xl mx-auto leading-relaxed">
            Across 226 Indian brands, only <strong class="text-slate-900">4.1%</strong> of AI citations pointed
            at the brand's own site. The other 96% sat on Amazon, Nykaa, Reddit and YouTube. We show you exactly
            which pages ChatGPT reads — and hand your team the work order.
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center mt-8">
            <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center px-6 rounded-xl bg-brand-600 text-white font-medium">
                Run a free audit
            </a>
            <a href="{{ route('pricing') }}" class="tap inline-flex items-center justify-center px-6 rounded-xl border border-slate-300 font-medium text-slate-700">
                See pricing
            </a>
        </div>
        <p class="text-xs text-slate-400 mt-3">No card required · Results in 60 seconds</p>
    </div>
</section>

<section class="px-4 py-12 bg-slate-50 border-y border-slate-200">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-center text-2xl font-bold text-slate-900">Monitoring tells you that you're invisible.<br class="hidden sm:block"> We tell you where to fix it.</h2>
        <div class="grid sm:grid-cols-3 gap-4 mt-10">
            @foreach([
                ['1', 'Measure', 'We run your category\'s real buyer prompts across ChatGPT, Perplexity, Gemini and Google AI Overviews — twice each, because AI answers are non-deterministic.'],
                ['2', 'Diagnose', 'Every cited URL is bucketed: owned, marketplace, community, video, review, editorial. You see the exact 14 pages driving 60% of your category\'s answers.'],
                ['3', 'Fix', 'Each gap becomes a ranked work order with a copy-paste asset — the listing rewrite, the Reddit angle, the YouTube brief. Then we verify it moved.'],
            ] as [$n, $title, $body])
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <div class="h-9 w-9 rounded-xl bg-brand-600 text-white grid place-items-center font-bold text-sm">{{ $n }}</div>
                    <h3 class="font-semibold text-slate-900 mt-3">{{ $title }}</h3>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">{{ $body }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="px-4 py-14">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold text-slate-900 text-center">What the India data actually says</h2>
        <div class="grid sm:grid-cols-3 gap-4 mt-8">
            @foreach([
                ['4.1%', 'of AI citations point at the brand\'s own domain', '226 Indian brands, 5 engines, 265 prompts'],
                ['0.737', 'correlation between YouTube presence and AI visibility', 'Ahrefs, 75,000 brands — stronger than backlinks at 0.218'],
                ['~40%', 'of AI answers cite Reddit somewhere', 'The single most-cited source across every major engine'],
            ] as [$stat, $label, $source])
                <div class="text-center p-5">
                    <p class="text-4xl font-bold text-brand-600">{{ $stat }}</p>
                    <p class="text-sm font-medium text-slate-900 mt-2">{{ $label }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $source }}</p>
                </div>
            @endforeach
        </div>
        <p class="text-center text-sm text-slate-500 mt-6 max-w-2xl mx-auto">
            A 300,000-domain study found <em>no</em> statistical correlation between having an llms.txt file
            and being cited. Half the market sells it as the fix. We'll tell you what actually moves.
        </p>
    </div>
</section>

<section class="px-4 py-12 bg-slate-900">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-2xl font-bold text-white">See your citation gap in 60 seconds</h2>
        <p class="text-slate-300 mt-3">Free. No card. We'll show you who AI names instead of you.</p>
        <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center px-6 mt-6 rounded-xl bg-white text-slate-900 font-medium">
            Run free audit
        </a>
    </div>
</section>

@if($posts->count())
<section class="px-4 py-14">
    <div class="max-w-5xl mx-auto">
        <h2 class="text-xl font-bold text-slate-900 mb-6">From the blog</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            @foreach($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="block rounded-2xl border border-slate-200 p-5 hover:border-slate-300">
                    @if($post->category)<span class="text-xs text-brand-600 font-medium">{{ $post->category->name }}</span>@endif
                    <h3 class="font-semibold text-slate-900 mt-1 leading-snug">{{ $post->title }}</h3>
                    <p class="text-sm text-slate-500 mt-2 line-clamp-3">{{ $post->summary() }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
