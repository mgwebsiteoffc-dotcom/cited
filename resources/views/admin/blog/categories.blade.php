@extends('layouts.admin')
@section('title','Blog categories')
@section('heading','Blog categories')
@section('content')
<div class="max-w-lg space-y-4">
    <form method="POST" action="{{ route('admin.blog.categories.store') }}" class="rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
        @csrf
        <h2 class="font-semibold text-slate-900 text-sm">Add category</h2>
        <input name="name" placeholder="Name" required class="w-full rounded-lg border-slate-300 py-2.5">
        <input name="description" placeholder="Description" class="w-full rounded-lg border-slate-300 py-2.5">
        <button class="tap px-4 rounded-lg bg-brand-600 text-white text-sm font-medium">Add</button>
    </form>
    <div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
        @foreach($categories as $c)
            <div class="p-3 flex items-center gap-3">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-900">{{ $c->name }}</p>
                    <p class="text-xs text-slate-500">{{ $c->posts_count }} posts</p>
                </div>
                <form method="POST" action="{{ route('admin.blog.categories.destroy', $c) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
                    <button class="tap text-slate-400 hover:text-rose-600 px-2">×</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
