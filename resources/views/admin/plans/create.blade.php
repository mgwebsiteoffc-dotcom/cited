@extends('layouts.admin')
@section('title','Add plan')
@section('heading','Add plan')
@section('content')
<form method="POST" action="{{ route('admin.plans.store') }}" class="max-w-2xl rounded-2xl bg-white border border-slate-200 p-4">
    @csrf
    @include('admin.plans._form', ['plan' => null])
    <button class="tap px-5 mt-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Create plan</button>
</form>
@endsection
