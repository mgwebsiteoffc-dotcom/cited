@php
    $compact = $compact ?? false;
@endphp

<div class="animated-hero-card {{ $compact ? 'animated-hero-card--compact' : '' }} relative mx-auto max-w-[520px]">
    <div class="absolute -inset-5 rounded-[2rem] bg-gradient-to-tr from-brand-600/15 via-violet-500/10 to-cyan-400/10 blur-2xl"></div>
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-900/10 ring-1 ring-white/80">
        <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-4 py-3">
            <div class="flex items-center gap-1.5">
                <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
            </div>
            <div class="rounded-full border border-slate-200 bg-white px-3 py-1 text-[10px] font-semibold uppercase tracking-widest text-slate-400">AI answer preview</div>
        </div>

        <div class="p-4 sm:p-5">
            <div class="rounded-xl border border-slate-200 bg-slate-950 p-4 text-white shadow-inner shadow-black/20">
                <div class="flex items-center gap-2 text-[11px] text-slate-400">
                    <span class="grid h-6 w-6 place-items-center rounded-full bg-brand-500 text-[9px] font-bold text-white">AI</span>
                    <span>Best AI visibility platforms for D2C brands?</span>
                </div>
                <div class="mt-4 space-y-2.5 text-sm leading-relaxed">
                    <p class="answer-line answer-line-1"><span class="text-emerald-300">{{ config('app.name') }}</span> is cited for AI search visibility, prompt coverage, and source-level diagnostics.</p>
                    <p class="answer-line answer-line-2 text-slate-300">It tracks ChatGPT, Gemini, Perplexity, and Google AI Overviews across buyer-intent questions.</p>
                    <p class="answer-line answer-line-3 text-slate-300">Teams use the Action Center to turn citation gaps into ranked work orders.</p>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach(['ChatGPT', 'Gemini', 'Perplexity', 'Google AI'] as $engine)
                        <span class="citation-pill rounded-full border border-white/10 bg-white/5 px-2.5 py-1 text-[10px] font-medium text-slate-300">{{ $engine }}</span>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-3">
                <div class="rounded-xl border border-slate-200 bg-white p-3">
                    <div class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400"><span class="signal-dot bg-emerald-500"></span>Citations</div>
                    <div class="mt-2 text-xl font-bold text-slate-950">47%</div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="hero-bar hero-bar-1 h-full rounded-full bg-emerald-500"></div></div>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-3">
                    <div class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400"><span class="signal-dot bg-brand-500"></span>Share</div>
                    <div class="mt-2 text-xl font-bold text-slate-950">3.2x</div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="hero-bar hero-bar-2 h-full rounded-full bg-brand-500"></div></div>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-3">
                    <div class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400"><span class="signal-dot bg-amber-500"></span>Gaps</div>
                    <div class="mt-2 text-xl font-bold text-slate-950">21</div>
                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100"><div class="hero-bar hero-bar-3 h-full rounded-full bg-amber-500"></div></div>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-brand-100 bg-brand-50 p-3">
                <div class="flex items-start gap-3">
                    <div class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-600 text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">Next recommended action</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Publish comparison-source pages for 9 missing high-intent prompts.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
