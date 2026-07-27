@extends('layouts.site')
@section('title', 'Blog')

@section('body')
<section class="px-4 py-12">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-3xl font-bold text-slate-900">Blog</h1>
        <p class="text-slate-600 mt-2">Field notes on AI visibility for Indian brands.</p>

        @if($categories->count())
        <div class="scroll-x -mx-4 px-4 mt-6">
            <div class="flex gap-2 w-max">
                <a href="{{ route('blog') }}" class="tap inline-flex items-center px-4 rounded-full text-xs font-medium border {{ ! request('category') ? 'bg-brand-600 text-white border-transparent' : 'bg-white text-slate-600 border-slate-200' }}">All</a>
                @foreach($categories as $c)
                    <a href="{{ route('blog', ['category' => $c->slug]) }}"
                       class="tap inline-flex items-center px-4 rounded-full text-xs font-medium border whitespace-nowrap {{ request('category') === $c->slug ? 'bg-brand-600 text-white border-transparent' : 'bg-white text-slate-600 border-slate-200' }}">
                        {{ $c->name }} ({{ $c->posts_count }})
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-8">
            @forelse($posts as $post)
                <a href="{{ route('blog.show', $post->slug) }}" class="rounded-2xl border border-slate-200 p-5 hover:border-slate-300 block">
                    @if($post->category)<span class="text-xs text-brand-600 font-medium">{{ $post->category->name }}</span>@endif
                    <h2 class="font-semibold text-slate-900 mt-1 leading-snug">{{ $post->title }}</h2>
                    <p class="text-sm text-slate-500 mt-2 line-clamp-3">{{ $post->summary() }}</p>
                    <p class="text-xs text-slate-400 mt-3">{{ $post->published_at?->format('d M Y') }} · {{ $post->readingTime() }} min read</p>
                </a>
            @empty
                <p class="col-span-full text-center text-slate-400 py-12">No posts yet.</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
