@extends('layouts.site')
@section('title', 'Pricing — AI Visibility Plans for Every Team')
@section('meta_description', 'Simple, transparent pricing. Track AI visibility across ChatGPT, Gemini, Perplexity and Google AI. Start free. Scale as you grow. GST invoice included.')

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [
        {
            "@@type": "Question",
            "name": "Is there a free trial?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. Every plan comes with a free trial period. No credit card required. You get full access to all features in your plan tier during the trial."
            }
        },
        {
            "@@type": "Question",
            "name": "Can I change plans later?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "Yes. You can upgrade or downgrade at any time. Changes take effect at the start of your next billing cycle. If you upgrade mid-cycle, you'll get prorated access immediately."
            }
        },
        {
            "@@type": "Question",
            "name": "Do competitors cost extra?",
            "acceptedAnswer": {
                "@@type": "Answer",
                "text": "No. Competitor tracking is included in every plan. Competitors are measured from the same prompt runs as your brand, so they cost you nothing extra."
            }
        }
    ]
}
</script>
@endsection

@section('body')
<section class="py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        {{-- Header --}}
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-xs font-semibold text-brand-600 uppercase tracking-widest mb-3">Pricing</span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 tracking-tight">Simple pricing.<br class="hidden sm:block"> Serious results.</h1>
            <p class="text-lg text-slate-500 mt-4 leading-relaxed">Start free. Scale when you're ready. Unlimited seats on every plan. Competitors tracked from the same runs — they cost nothing extra.</p>
        </div>

        {{-- Plans Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($plans as $p)
                <div class="rounded-2xl border-2 p-6 flex flex-col {{ $p->is_featured ? 'border-brand-600 relative shadow-xl shadow-brand-600/10' : 'border-slate-200 hover:border-slate-300' }} transition-all">
                    @if($p->is_featured)
                        <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 text-[10px] font-bold bg-brand-600 text-white px-4 py-1 rounded-full uppercase tracking-wider">Most Popular</span>
                    @endif
                    <h3 class="font-bold text-slate-900 text-lg">{{ $p->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1 min-h-[32px]">{{ $p->description }}</p>
                    <p class="text-4xl font-bold text-slate-900 mt-4">
                        ₹{{ number_format($p->price_inr) }}<span class="text-sm font-normal text-slate-500">/mo</span>
                    </p>
                    <p class="text-xs text-slate-400 mt-1">₹{{ number_format($p->price_inr_annual) }}/yr · 2 months free</p>

                    <ul class="text-sm text-slate-600 space-y-2.5 mt-6 flex-1">
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $p->max_prompts }} tracked prompts
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $p->max_engines }} AI engines
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $p->cadenceLabel() }} tracking
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $p->max_competitors }} competitors
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $p->max_projects }} brand{{ $p->max_projects > 1 ? 's' : '' }}
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            Citation source graph
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            Unlimited seats
                        </li>
                        @if($p->action_center)
                        <li class="flex gap-2.5 font-semibold text-slate-900">
                            <svg class="w-4 h-4 text-brand-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            Action center
                        </li>
                        @endif
                        @if($p->white_label)
                        <li class="flex gap-2.5 font-semibold text-slate-900">
                            <svg class="w-4 h-4 text-brand-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            White-label reports
                        </li>
                        @endif
                        @if($p->api_access)
                        <li class="flex gap-2.5 font-semibold text-slate-900">
                            <svg class="w-4 h-4 text-brand-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            API access
                        </li>
                        @endif
                    </ul>

                    <a href="{{ route('register', ['plan' => $p->slug]) }}"
                       class="tap mt-6 inline-flex items-center justify-center rounded-xl text-sm font-semibold py-3 {{ $p->is_featured ? 'bg-brand-600 text-white hover:bg-brand-700 shadow-lg shadow-brand-600/25' : 'border border-slate-300 text-slate-700 hover:bg-slate-50' }} transition-all">
                        Start free trial
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Managed Service --}}
        <div class="mt-12 rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800 p-8 sm:p-10 max-w-4xl mx-auto">
            <div class="flex flex-col sm:flex-row items-center gap-6">
                <div class="flex-1 text-center sm:text-left">
                    <span class="inline-block text-xs font-semibold text-brand-400 uppercase tracking-widest mb-2">Done for you</span>
                    <h3 class="text-xl font-bold text-white">Managed GEO — we do the work</h3>
                    <p class="text-sm text-slate-400 mt-2 leading-relaxed">Platform access plus our team executing the marketplace, community and video work orders every month. Full reporting included.</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-bold text-white">₹75,000<span class="text-base font-normal text-slate-400">/mo</span></p>
                    <a href="{{ route('audit') }}" class="tap inline-flex items-center px-6 py-2.5 mt-3 rounded-xl bg-white text-slate-900 font-semibold text-sm hover:bg-slate-100 transition-colors">Get started</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="py-16 sm:py-24 bg-slate-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-12">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Pricing FAQ</h2>
        </div>
        <div class="space-y-3">
            @php
                $pricingFaqs = [
                    ['q' => 'Is there a free trial?', 'a' => 'Yes. Every plan comes with a free trial period. No credit card required. You get full access to all features in your plan tier during the trial.'],
                    ['q' => 'Can I change plans later?', 'a' => 'Yes. You can upgrade or downgrade at any time. Changes take effect at the start of your next billing cycle. If you upgrade mid-cycle, you\'ll get prorated access immediately.'],
                    ['q' => 'Do competitors cost extra?', 'a' => 'No. Competitor tracking is included in every plan. Competitors are measured from the same prompt runs as your brand, so they cost you nothing extra.'],
                    ['q' => 'What payment methods do you accept?', 'a' => 'We accept all major credit and debit cards via Razorpay, UPI, net banking, and bank transfers for annual plans. GST invoices are generated automatically.'],
                    ['q' => 'Is there a discount for annual billing?', 'a' => 'Yes. Annual billing gives you 2 months free compared to monthly billing. That\'s roughly a 17% discount.'],
                ];
            @endphp
            @foreach($pricingFaqs as $faq)
                <div class="rounded-xl border border-slate-200 bg-white" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="text-sm font-semibold text-slate-900 pr-4">{{ $faq['q'] }}</span>
                        <svg class="w-5 h-5 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-collapse class="px-5 pb-5">
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
