@extends('layouts.admin')
@section('title','Blog')
@section('heading','Blog posts')
@section('actions')
<div class="flex gap-2">
<a href="{{ route('admin.blog.categories') }}" class="tap inline-flex items-center px-3 rounded-lg border border-slate-300 text-sm">Categories</a>
<a href="{{ route('admin.blog.create') }}" class="tap inline-flex items-center px-4 rounded-lg bg-brand-600 text-white text-sm font-medium">New post</a>
</div>
@endsection

@section('content')
<form class="mb-4 flex gap-2">
    <input name="q" value="{{ request('q') }}" placeholder="Search title" class="flex-1 rounded-lg border-slate-300 py-2.5 text-sm">
    <select name="status" class="rounded-lg border-slate-300 py-2.5 text-sm">
        <option value="">All</option>
        <option value="draft" @selected(request('status')==='draft')>Draft</option>
        <option value="published" @selected(request('status')==='published')>Published</option>
    </select>
    <button class="tap px-4 rounded-lg bg-slate-900 text-white text-sm">Go</button>
</form>

<div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
    @forelse($posts as $post)
        <div class="p-3 flex items-center gap-3">
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-900 truncate">{{ $post->title }}</p>
                <p class="text-xs text-slate-500">
                    {{ $post->category?->name ?? 'Uncategorised' }} ·
                    {{ $post->published_at?->format('d M Y') ?? 'unpublished' }} ·
                    {{ $post->views }} views
                </p>
            </div>
            <span class="text-[10px] px-2 py-0.5 rounded shrink-0 {{ $post->status==='published'?'bg-emerald-100 text-emerald-700':'bg-slate-100 text-slate-600' }}">{{ $post->status }}</span>
            <a href="{{ route('admin.blog.edit', $post) }}" class="tap grid place-items-center text-slate-400 hover:text-slate-700 px-1" aria-label="Edit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.4a2 2 0 112.8 2.8L11.8 15.8 8 17l1.2-3.8 9.4-9.4z"/></svg>
            </a>
            <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" onsubmit="return confirm('Delete post?')">@csrf @method('DELETE')
                <button class="tap grid place-items-center text-slate-400 hover:text-rose-600 px-1" aria-label="Delete">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 7l-.9 12.1a2 2 0 01-2 1.9H7.9a2 2 0 01-2-1.9L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                </button>
            </form>
        </div>
    @empty
        <p class="p-8 text-center text-sm text-slate-400">No posts yet.</p>
    @endforelse
</div>
<div class="mt-4">{{ $posts->links() }}</div>
@endsection
