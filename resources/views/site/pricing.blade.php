@extends('layouts.site')
@section('title', 'Pricing')

@section('body')
<section class="px-4 py-12 sm:py-16">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-2xl mx-auto">
            <h1 class="text-3xl sm:text-4xl font-bold text-slate-900">Pricing in rupees. GST invoice included.</h1>
            <p class="text-slate-600 mt-3">Unlimited seats on every plan. Competitors tracked from the same runs, so they cost you nothing extra.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-10">
            @foreach($plans as $p)
                <div class="rounded-2xl border-2 p-5 flex flex-col {{ $p->is_featured ? 'border-brand-600 relative' : 'border-slate-200' }}">
                    @if($p->is_featured)
                        <span class="absolute -top-3 left-1/2 -translate-x-1/2 text-[10px] font-semibold bg-brand-600 text-white px-3 py-1 rounded-full">MOST POPULAR</span>
                    @endif
                    <h3 class="font-semibold text-slate-900">{{ $p->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1 min-h-[32px]">{{ $p->description }}</p>
                    <p class="text-3xl font-bold text-slate-900 mt-3">
                        ₹{{ number_format($p->price_inr) }}<span class="text-sm font-normal text-slate-500">/mo</span>
                    </p>
                    <p class="text-xs text-slate-400">₹{{ number_format($p->price_inr_annual) }}/yr — 2 months free</p>

                    <ul class="text-sm text-slate-600 space-y-2 mt-4 flex-1">
                        <li class="flex gap-2"><span class="text-emerald-500">✓</span> {{ $p->max_prompts }} tracked prompts</li>
                        <li class="flex gap-2"><span class="text-emerald-500">✓</span> {{ $p->max_engines }} AI engines</li>
                        <li class="flex gap-2"><span class="text-emerald-500">✓</span> {{ $p->cadenceLabel() }} tracking</li>
                        <li class="flex gap-2"><span class="text-emerald-500">✓</span> {{ $p->max_competitors }} competitors</li>
                        <li class="flex gap-2"><span class="text-emerald-500">✓</span> {{ $p->max_projects }} brand{{ $p->max_projects > 1 ? 's' : '' }}</li>
                        <li class="flex gap-2"><span class="text-emerald-500">✓</span> Citation source graph</li>
                        <li class="flex gap-2"><span class="text-emerald-500">✓</span> Unlimited seats</li>
                        @if($p->action_center)<li class="flex gap-2 font-medium text-slate-900"><span class="text-emerald-500">✓</span> Action center</li>@endif
                        @if($p->white_label)<li class="flex gap-2 font-medium text-slate-900"><span class="text-emerald-500">✓</span> White-label reports</li>@endif
                        @if($p->api_access)<li class="flex gap-2 font-medium text-slate-900"><span class="text-emerald-500">✓</span> API access</li>@endif
                    </ul>

                    <a href="{{ route('register', ['plan' => $p->slug]) }}"
                       class="tap mt-5 inline-flex items-center justify-center rounded-lg text-sm font-medium {{ $p->is_featured ? 'bg-brand-600 text-white' : 'border border-slate-300 text-slate-700' }}">
                        Start free trial
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-10 rounded-2xl bg-slate-50 border border-slate-200 p-6 text-center max-w-3xl mx-auto">
            <h3 class="font-semibold text-slate-900">Managed GEO — we do the work</h3>
            <p class="text-sm text-slate-600 mt-2">
                Platform plus our team executing the marketplace, community and video work orders every month.
                From ₹75,000/mo.
            </p>
        </div>
    </div>
</section>
@endsection
