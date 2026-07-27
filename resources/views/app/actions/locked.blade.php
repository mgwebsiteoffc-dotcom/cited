@extends('layouts.app')
@section('title', 'Action center')
@section('heading', 'Action center')

@section('content')
<div class="max-w-lg mx-auto text-center py-10">
    <div class="h-14 w-14 rounded-2xl bg-amber-100 grid place-items-center mx-auto">
        <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
    </div>
    <h2 class="text-lg font-semibold text-slate-900 mt-4">Action center is on Growth and above</h2>
    <p class="text-sm text-slate-500 mt-2">
        Monitoring tells you that you're invisible. The Action center tells you which marketplace listing,
        Reddit thread or YouTube video to fix — with the copy-paste work order.
    </p>
    <a href="{{ route('billing.index') }}" class="tap inline-flex items-center px-5 mt-5 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Upgrade plan</a>
</div>
@endsection
