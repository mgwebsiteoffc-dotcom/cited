@extends('layouts.admin')
@section('title','Edit post')
@section('heading','Edit post')
@section('content')
<form method="POST" action="{{ route('admin.blog.update', $post) }}" class="max-w-3xl rounded-2xl bg-white border border-slate-200 p-4">
    @csrf @method('PUT')
    @include('admin.blog._form', ['post' => $post])
    <div class="flex gap-2 mt-5">
        <button class="tap px-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Save post</button>
        @if($post->status === 'published')
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="tap inline-flex items-center px-4 rounded-lg border border-slate-300 text-sm">View live</a>
        @endif
    </div>
</form>
@endsection
