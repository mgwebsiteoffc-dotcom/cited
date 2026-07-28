@extends('layouts.site')
@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->summary())
@section('og_type', 'article')

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Article",
    "headline": "{{ $post->title }}",
    "description": "{{ Str::limit(strip_tags($post->meta_description ?: $post->summary()), 200) }}",
    "datePublished": "{{ $post->published_at?->toISOString() }}",
    "dateModified": "{{ $post->updated_at->toISOString() }}",
    "author": {
        "@@type": "Person",
        "name": "{{ $post->author?->name ?? config('app.name') }}"
    },
    "publisher": {
        "@@type": "Organization",
        "name": "{{ config('app.name') }}"
    },
    "mainEntityOfPage": {
        "@@type": "WebPage",
        "@@id": "{{ url()->current() }}"
    }
    @if($post->cover_image)
    ,"image": "{{ $post->cover_image }}"
    @endif
}
</script>
@endsection

@section('body')
<article class="px-4 py-12 sm:py-16">
    <div class="max-w-3xl mx-auto">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-8" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-slate-600 transition-colors">Home</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('blog') }}" class="hover:text-slate-600 transition-colors">Blog</a>
            @if($post->category)
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="hover:text-slate-600 transition-colors">{{ $post->category->name }}</a>
            @endif
        </nav>

        @if($post->category)
            <a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3 hover:text-brand-700 transition-colors">{{ $post->category->name }}</a>
        @endif

        <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-bold text-slate-900 leading-tight tracking-tight">{{ $post->title }}</h1>

        <div class="flex items-center gap-3 mt-4 text-sm text-slate-500">
            <time datetime="{{ $post->published_at?->toISOString() }}">{{ $post->published_at?->format('d M Y') }}</time>
            <span>·</span>
            <span>{{ $post->readingTime() }} min read</span>
            @if($post->author)
                <span>·</span>
                <span>{{ $post->author->name }}</span>
            @endif
        </div>

        @if($post->excerpt)
            <p class="text-lg text-slate-600 mt-6 leading-relaxed border-l-2 border-brand-200 pl-4">{{ $post->excerpt }}</p>
        @endif

        {{-- Content --}}
        <div class="mt-10 prose-content">
            {!! $post->body !!}
        </div>

        {{-- Share --}}
        <div class="mt-10 pt-6 border-t border-slate-200">
            <p class="text-sm font-semibold text-slate-700 mb-3">Share this article</p>
            <div class="flex gap-2">
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="tap inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 text-sm text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    Twitter
                </a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="tap inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 text-sm text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    LinkedIn
                </a>
                <button onclick="navigator.clipboard.writeText(window.location.href); this.textContent='Copied!'" class="tap inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 text-sm text-slate-600 hover:bg-slate-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Copy link
                </button>
            </div>
        </div>

        {{-- CTA --}}
        <div class="mt-12 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 p-8 text-center">
            <h2 class="text-xl font-bold text-white">See your own citation gap</h2>
            <p class="text-slate-300 text-sm mt-2">Free audit. No card required. Results in 60 seconds.</p>
            <a href="{{ route('audit') }}" class="tap inline-flex items-center justify-center gap-2 px-6 py-3 mt-5 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">
                Run free audit
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        {{-- Related --}}
        @if($related->count())
        <div class="mt-16">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Related articles</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                @foreach($related as $r)
                    <a href="{{ route('blog.show', $r->slug) }}" class="group rounded-xl border border-slate-200 p-5 hover:border-brand-200 hover:shadow-md transition-all">
                        @if($r->category)<span class="text-xs font-semibold text-brand-600 uppercase tracking-wider">{{ $r->category->name }}</span>@endif
                        <h3 class="font-semibold text-slate-900 mt-1.5 group-hover:text-brand-700 transition-colors">{{ $r->title }}</h3>
                        <p class="text-sm text-slate-500 mt-1.5 line-clamp-2">{{ $r->summary(120) }}</p>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</article>
@endsection
