@extends('layouts.site')
@section('title', 'Free AI Visibility Audit — See What ChatGPT Says About Your Brand')
@section('meta_description', 'Run a free AI visibility audit in 60 seconds. See whether ChatGPT, Perplexity and Gemini name your brand — and who they name instead. No credit card required.')

@section('body')
<section class="py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            {{-- Left: Info --}}
            <div>
                <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-4">Free audit</span>
                <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight leading-tight">See your brand's<br> AI visibility in 60 seconds</h1>
                <p class="text-lg text-slate-500 mt-4 leading-relaxed">We run your category's real buyer prompts across ChatGPT, Perplexity and Gemini, then show you exactly what they say — and who they cite instead of you.</p>

                <div class="mt-8 space-y-4">
                    @foreach([
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'title' => 'Visibility Score', 'desc' => 'See how often AI names your brand vs competitors'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>', 'title' => 'Citation Sources', 'desc' => 'Discover which platforms AI reads for your category'],
                        ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>', 'title' => 'Competitor Map', 'desc' => 'See who AI names instead of you and how often'],
                    ] as $item)
                        <div class="flex gap-4">
                            <div class="h-10 w-10 rounded-xl bg-brand-50 border border-brand-100 grid place-items-center shrink-0">
                                <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 text-sm">{{ $item['title'] }}</h3>
                                <p class="text-sm text-slate-500 mt-0.5">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Form --}}
            <div>
                <form method="POST" action="{{ route('audit.run') }}" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xl shadow-slate-200/50 space-y-5">
                    @csrf
                    <div class="text-center mb-2">
                        <h2 class="text-xl font-bold text-slate-900">Run your free audit</h2>
                        <p class="text-sm text-slate-500 mt-1">No credit card. Results in 60 seconds.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Brand name *</label>
                        <input name="brand_name" value="{{ old('brand_name') }}" required
                               class="w-full rounded-lg border border-slate-300 py-3 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                               placeholder="e.g. Minimalist">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Website *</label>
                        <input name="domain" value="{{ old('domain') }}" required
                               class="w-full rounded-lg border border-slate-300 py-3 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                               placeholder="e.g. beminimalist.co">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Category</label>
                        <input name="category" value="{{ old('category') }}"
                               class="w-full rounded-lg border border-slate-300 py-3 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                               placeholder="e.g. face serum, project management software">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email <span class="text-slate-400 font-normal">(for full citation list)</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full rounded-lg border border-slate-300 py-3 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                               placeholder="you@brand.com">
                    </div>
                    <button class="tap w-full rounded-xl bg-slate-900 text-white font-semibold py-3.5 hover:bg-slate-800 transition-colors shadow-lg shadow-slate-900/20">
                        Run my audit
                    </button>
                    <p class="text-xs text-center text-slate-400">Takes about 60 seconds · Powered by real AI engine queries</p>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
