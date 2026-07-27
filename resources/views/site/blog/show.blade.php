@extends('layouts.site')
@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: $post->summary())

@section('body')
<article class="px-4 py-12">
    <div class="max-w-2xl mx-auto">
        @if($post->category)
            <a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="text-sm text-brand-600 font-medium">{{ $post->category->name }}</a>
        @endif
        <h1 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-2 leading-tight">{{ $post->title }}</h1>
        <p class="text-sm text-slate-400 mt-3">
            {{ $post->published_at?->format('d M Y') }} · {{ $post->readingTime() }} min read
            @if($post->author) · {{ $post->author->name }} @endif
        </p>

        @if($post->excerpt)
            <p class="text-lg text-slate-600 mt-5 leading-relaxed">{{ $post->excerpt }}</p>
        @endif

        <div class="mt-8 text-slate-700 leading-relaxed space-y-4 [&>h2]:text-xl [&>h2]:font-semibold [&>h2]:text-slate-900 [&>h2]:mt-8 [&>ul]:list-disc [&>ul]:list-inside [&>ul]:space-y-1 [&_a]:text-brand-600 [&_a]:underline">
            {!! $post->body !!}
        </div>

        <div class="mt-12 rounded-2xl bg-slate-900 p-6 text-center">
            <h2 class="text-lg font-bold text-white">See your own citation gap</h2>
            <p class="text-slate-300 text-sm mt-2">Free audit. No card required.</p>
            <a href="{{ route('audit') }}" class="tap inline-flex items-center px-6 mt-4 rounded-xl bg-white text-slate-900 font-medium">Run free audit</a>
        </div>

        @if($related->count())
        <div class="mt-12">
            <h2 class="font-semibold text-slate-900 mb-4">Related</h2>
            <div class="space-y-3">
                @foreach($related as $r)
                    <a href="{{ route('blog.show', $r->slug) }}" class="block rounded-xl border border-slate-200 p-4 hover:border-slate-300">
                        <h3 class="font-medium text-slate-900">{{ $r->title }}</h3>
                        <p class="text-sm text-slate-500 mt-1 line-clamp-2">{{ $r->summary(120) }}</p>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</article>
@endsection
