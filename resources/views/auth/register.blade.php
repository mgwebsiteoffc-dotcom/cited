@extends('layouts.guest')
@section('title', 'Start free trial')

@section('content')
<h1 class="text-xl font-semibold text-slate-900">Start your free trial</h1>
<p class="text-sm text-slate-500 mt-1 mb-5">{{ config('geo.trial_days') }} days. No card required.</p>

<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Your name</label>
        <input name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 py-2.5">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Company / agency</label>
        <input name="company" value="{{ old('company') }}" required class="w-full rounded-lg border-slate-300 py-2.5">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Work email</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300 py-2.5">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Phone (WhatsApp)</label>
        <input name="phone" value="{{ old('phone') }}" class="w-full rounded-lg border-slate-300 py-2.5" placeholder="+91">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Plan</label>
        <select name="plan_id" class="w-full rounded-lg border-slate-300 py-2.5">
            @foreach($plans as $p)
                <option value="{{ $p->id }}" @selected(request('plan') == $p->slug)>
                    {{ $p->name }} — ₹{{ number_format($p->price_inr) }}/mo
                </option>
            @endforeach
        </select>
    </div>
    <div class="grid grid-cols-1 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" required class="w-full rounded-lg border-slate-300 py-2.5">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Confirm password</label>
            <input type="password" name="password_confirmation" required class="w-full rounded-lg border-slate-300 py-2.5">
        </div>
    </div>
    <button class="tap w-full rounded-lg bg-brand-600 text-white text-sm font-medium">Create account</button>
</form>
@endsection

@section('below')
<p class="text-center text-sm text-slate-500 mt-5">
    Already have an account? <a href="{{ route('login') }}" class="text-brand-600 font-medium">Log in</a>
</p>
@endsection
