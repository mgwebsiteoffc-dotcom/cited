<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-white antialiased">
<div class="min-h-full grid lg:grid-cols-[1.05fr_.95fr]">
    {{-- Left: Publive-style brand / animated product panel --}}
    <aside class="relative hidden overflow-hidden bg-slate-950 lg:flex lg:flex-col lg:justify-between p-10 xl:p-14">
        <div class="absolute -top-40 -right-32 h-96 w-96 rounded-full bg-brand-500/20 blur-3xl"></div>
        <div class="absolute -bottom-44 -left-32 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <a href="{{ route('home') }}" class="relative z-10 flex items-center gap-2.5">
            <div class="h-10 w-10 rounded-xl bg-brand-600 grid place-items-center text-white font-bold shadow-sm">C</div>
            <span class="font-bold text-white text-xl tracking-tight">{{ config('app.name') }}</span>
        </a>

        <div class="relative z-10 my-10 max-w-xl">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-[11px] font-semibold text-brand-100">
                <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full rounded-full bg-brand-300 opacity-75 animate-ping"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-brand-300"></span></span>
                Built for the answer-engine era
            </div>
            <h2 class="mt-5 text-4xl xl:text-5xl font-bold text-white leading-tight tracking-tight">Own the AI conversation about your brand</h2>
            <p class="text-slate-400 mt-4 leading-relaxed max-w-lg">Track what ChatGPT, Gemini, Perplexity, and Google AI say about you. See which sources they read and get the work order to fix every citation gap.</p>

            <div class="mt-8">
                @include('components.ai-hero-card', ['compact' => true])
            </div>
        </div>

        <div class="relative z-10 grid grid-cols-3 gap-4 border-t border-white/10 pt-6">
            <div>
                <p class="text-2xl font-bold text-white">226</p>
                <p class="text-xs text-slate-500 mt-1">Brands studied</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-white">4</p>
                <p class="text-xs text-slate-500 mt-1">AI engines</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-white">60s</p>
                <p class="text-xs text-slate-500 mt-1">Audit time</p>
            </div>
        </div>
    </aside>

    {{-- Right: Form --}}
    <main class="flex min-h-screen flex-col justify-center bg-gradient-to-b from-slate-50 to-white py-8 px-4 sm:px-6 lg:px-10 xl:px-16">
        <div class="w-full max-w-md mx-auto">
            {{-- Mobile logo --}}
            <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 mb-8 lg:hidden">
                <div class="h-9 w-9 rounded-xl bg-brand-600 grid place-items-center text-white font-bold text-sm shadow-sm shadow-brand-600/25">C</div>
                <span class="font-bold text-slate-900 text-lg tracking-tight">{{ config('app.name') }}</span>
            </a>

            <div class="mb-6 hidden lg:block">
                <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-900 transition">← Back to website</a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xl shadow-slate-900/5">
                @yield('content')
            </div>
            @yield('below')
        </div>
    </main>
</div>
</body>
</html>
