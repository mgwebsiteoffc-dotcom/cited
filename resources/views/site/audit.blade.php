@extends('layouts.site')
@section('title', 'Free AI visibility audit')

@section('body')
<section class="px-4 py-12 sm:py-16">
    <div class="max-w-lg mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Free AI visibility audit</h1>
            <p class="text-slate-600 mt-3">See whether ChatGPT, Perplexity and Gemini name your brand — and who they name instead.</p>
        </div>

        <form method="POST" action="{{ route('audit.run') }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Brand name *</label>
                <input name="brand_name" value="{{ old('brand_name') }}" required class="w-full rounded-lg border-slate-300 py-2.5" placeholder="Minimalist">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Website *</label>
                <input name="domain" value="{{ old('domain') }}" required class="w-full rounded-lg border-slate-300 py-2.5" placeholder="beminimalist.co">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <input name="category" value="{{ old('category') }}" class="w-full rounded-lg border-slate-300 py-2.5" placeholder="face serum">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email (for the full citation list)</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-lg border-slate-300 py-2.5" placeholder="you@brand.com">
                <p class="text-xs text-slate-400 mt-1">Optional. Score shows either way.</p>
            </div>
            <button class="tap w-full rounded-xl bg-brand-600 text-white font-medium">Run my audit</button>
            <p class="text-xs text-center text-slate-400">Takes about 60 seconds</p>
        </form>
    </div>
</section>
@endsection
