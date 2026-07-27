@extends('layouts.admin')
@section('title','Edit plan')
@section('heading','Edit ' . $plan->name)
@section('content')
<form method="POST" action="{{ route('admin.plans.update', $plan) }}" class="max-w-2xl rounded-2xl bg-white border border-slate-200 p-4">
    @csrf @method('PUT')
    @include('admin.plans._form', ['plan' => $plan])
    <button class="tap px-5 mt-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Save plan</button>
</form>
@endsection
