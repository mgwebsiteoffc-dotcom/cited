@extends('layouts.guest')
@section('title', 'Log in')

@section('content')
<h1 class="text-xl font-semibold text-slate-900">Log in</h1>
<p class="text-sm text-slate-500 mt-1 mb-5">Welcome back.</p>

@if($errors->any())
    <div class="rounded-xl bg-rose-50 border border-rose-200 px-3 py-2.5 text-sm text-rose-700 mb-4">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
               class="w-full rounded-lg border-slate-300 py-2.5">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
        <input type="password" name="password" required class="w-full rounded-lg border-slate-300 py-2.5">
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="checkbox" name="remember" class="rounded border-slate-300"> Remember me
    </label>
    <button class="tap w-full rounded-lg bg-brand-600 text-white text-sm font-medium">Log in</button>
</form>
@endsection

@section('below')
<p class="text-center text-sm text-slate-500 mt-5">
    No account? <a href="{{ route('register') }}" class="text-brand-600 font-medium">Start free trial</a>
</p>
@endsection
