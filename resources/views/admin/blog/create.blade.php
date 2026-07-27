@extends('layouts.admin')
@section('title','New post')
@section('heading','New post')
@section('content')
<form method="POST" action="{{ route('admin.blog.store') }}" class="max-w-3xl rounded-2xl bg-white border border-slate-200 p-4">
    @csrf
    @include('admin.blog._form', ['post' => null])
    <button class="tap px-5 mt-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Create post</button>
</form>
@endsection
