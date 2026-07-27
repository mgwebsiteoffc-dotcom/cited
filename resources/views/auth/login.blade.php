@extends('layouts.guest')
@section('title', 'Log in')

@section('content')
<h1 class="text-2xl font-bold text-slate-900 tracking-tight">Welcome back</h1>
<p class="text-sm text-slate-500 mt-1 mb-6">Log in to your {{ config('app.name') }} account.</p>

@if($errors->any())
    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700 mb-5">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
               class="w-full rounded-lg border border-slate-300 py-3 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
               placeholder="you@company.com">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
        <input type="password" name="password" required
               class="w-full rounded-lg border border-slate-300 py-3 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
               placeholder="Enter your password">
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
        Remember me
    </label>
    <button class="tap w-full rounded-xl bg-slate-900 text-white font-semibold py-3 hover:bg-slate-800 transition-colors shadow-lg shadow-slate-900/20">Log in</button>
</form>
@endsection

@section('below')
<p class="text-center text-sm text-slate-500 mt-6">
    No account? <a href="{{ route('register') }}" class="text-brand-600 font-semibold hover:text-brand-700 transition-colors">Start free trial</a>
</p>
@endsection
