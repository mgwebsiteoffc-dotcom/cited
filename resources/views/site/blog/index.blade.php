@extends('layouts.site')
@section('title', 'Blog — AI Visibility Insights & Research')
@section('meta_description', 'Field notes on AI visibility for brands. Research, guides, and actionable insights on ChatGPT citations, GEO, and AI search optimization.')

@section('body')
<section class="px-4 py-12 sm:py-16">
    <div class="max-w-7xl mx-auto">
        {{-- Header --}}
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">Blog</span>
            <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">AI visibility insights</h1>
            <p class="text-lg text-slate-500 mt-3 leading-relaxed">Research, guides, and field notes on what AI engines actually read — and how to make them cite you.</p>
        </div>

        {{-- Categories --}}
        @if($categories->count())
        <div class="scroll-x -mx-4 px-4 mb-10">
            <div class="flex gap-2 w-max mx-auto">
                <a href="{{ route('blog') }}" class="tap inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold border transition-colors {{ ! request('category') ? 'bg-slate-900 text-white border-transparent' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">All</a>
                @foreach($categories as $c)
                    <a href="{{ route('blog', ['category' => $c->slug]) }}"
                       class="tap inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold border whitespace-nowrap transition-colors {{ request('category') === $c->slug ? 'bg-slate-900 text-white border-transparent' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300' }}">
                        {{ $c->name }} ({{ $c->posts_count }})
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Posts Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="group rounded-2xl border border-slate-200 bg-white p-6 hover:border-brand-200 hover:shadow-lg hover:shadow-brand-50 transition-all block">
                    @if($post->category)<span class="text-xs font-semibold text-brand-600 uppercase tracking-wider">{{ $post->category->name }}</span>@endif
                    <h2 class="font-semibold text-slate-900 mt-2 leading-snug group-hover:text-brand-700 transition-colors text-base">{{ $post->title }}</h2>
                    <p class="text-sm text-slate-500 mt-2 line-clamp-3 leading-relaxed">{{ $post->summary() }}</p>
                    <p class="text-xs text-slate-400 mt-4 flex items-center gap-2">
                        <span>{{ $post->published_at?->format('d M Y') }}</span>
                        <span>·</span>
                        <span>{{ $post->readingTime() }} min read</span>
                    </p>
                </a>
            @empty
                <div class="col-span-full text-center py-16">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    <p class="text-slate-400 font-medium">No posts yet.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-10">{{ $posts->links() }}</div>
    </div>
</section>

{{-- CTA --}}
<section class="py-16 sm:py-20 bg-slate-950">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Ready to see your AI visibility?</h2>
        <p class="text-slate-400 mt-3">Run a free audit. Results in 60 seconds.</p>
        <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 mt-6 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">
            Run free audit
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
        </a>
    </div>
</section>
@endsection
