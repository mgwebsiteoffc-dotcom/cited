@extends('layouts.guest')
@section('title', 'Start free trial')

@section('content')
<h1 class="text-xl font-bold text-slate-900 tracking-tight">Start your free trial</h1>
<p class="text-sm text-slate-500 mt-1 mb-4">{{ config('geo.trial_days') }} days. No credit card required.</p>

<form method="POST" action="{{ route('register') }}" class="space-y-3">
    @csrf
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Your name</label>
            <input name="name" value="{{ old('name') }}" required
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="John Smith">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Company / agency</label>
            <input name="company" value="{{ old('company') }}" required
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="Acme Inc">
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Work email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="you@company.com">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Phone <span class="text-slate-400 font-normal">optional</span></label>
            <input name="phone" value="{{ old('phone') }}"
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="+91">
        </div>
    </div>
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1">Plan</label>
        <select name="plan_id" class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors">
            @foreach($plans as $p)
                <option value="{{ $p->id }}" @selected(request('plan') == $p->slug)>
                    {{ $p->name }} — ₹{{ number_format($p->price_inr) }}/mo
                </option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="Minimum 8 characters">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Confirm password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="Re-enter password">
        </div>
    </div>
    <button class="tap w-full rounded-xl bg-brand-600 text-white font-semibold py-2.5 hover:bg-brand-700 transition-colors shadow-lg shadow-brand-600/20">Create account</button>
    <p class="text-xs text-center text-slate-400">By creating an account you agree to our Terms of Service.</p>
</form>
@endsection

@section('below')
<p class="text-center text-sm text-slate-500 mt-4">
    Already have an account? <a href="{{ route('login') }}" class="text-brand-600 font-semibold hover:text-brand-700 transition-colors">Log in</a>
</p>
@endsection
