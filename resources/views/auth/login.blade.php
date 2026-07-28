@extends('layouts.guest')
@section('title', 'Log in')

@section('content')
<h1 class="text-xl font-bold text-slate-900 tracking-tight">Welcome back</h1>
<p class="text-sm text-slate-500 mt-1 mb-4">Log in to your {{ config('app.name') }} account.</p>

@if($errors->any())
    <div class="rounded-lg bg-rose-50 border border-rose-200 px-3 py-2.5 text-sm text-rose-700 mb-4">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('login') }}" class="space-y-3">
    @csrf
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autofocus
               class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
               placeholder="you@company.com">
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
        <input type="password" name="password" required
               class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
               placeholder="Enter your password">
    </div>
    <div class="flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            Remember me
        </label>
        <a href="#" class="text-sm text-brand-600 font-medium hover:text-brand-700 transition-colors">Forgot password?</a>
    </div>
    <button class="tap w-full rounded-lg bg-brand-600 text-white font-semibold py-2.5 hover:bg-brand-700 transition-colors shadow-sm shadow-brand-600/20">Log in</button>
</form>

<div class="relative my-4">
    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
    <div class="relative flex justify-center"><span class="bg-white px-3 text-xs text-slate-400">or</span></div>
</div>

<a href="{{ route('audit') }}" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    Run a free audit first
</a>
@endsection

@section('below')
<p class="text-center text-sm text-slate-500 mt-4">
    No account? <a href="{{ route('register') }}" class="text-brand-600 font-semibold hover:text-brand-700 transition-colors">Start free trial</a>
</p>
@endsection
