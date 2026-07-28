<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-slate-50 antialiased">
<div class="min-h-full flex flex-col lg:flex-row">
    {{-- Left: Brand panel (desktop) --}}
    <div class="hidden lg:flex lg:w-1/2 xl:w-5/12 bg-slate-900 flex-col justify-between p-10 xl:p-16 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-600/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="relative">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 grid place-items-center text-white font-bold shadow-sm">C</div>
                <span class="font-bold text-white text-xl tracking-tight">{{ config('app.name') }}</span>
            </a>
        </div>
        <div class="relative">
            <h2 class="text-2xl font-bold text-white leading-tight">Own the AI conversation about your brand</h2>
            <p class="text-slate-400 mt-3 leading-relaxed">Track what ChatGPT, Gemini, and Perplexity say about your brand. See which sources they read. Get the work order to fix it.</p>
            <div class="mt-8 grid grid-cols-3 gap-4">
                <div>
                    <p class="text-2xl font-bold text-white">4.1%</p>
                    <p class="text-xs text-slate-500 mt-1">Avg owned citations</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">4</p>
                    <p class="text-xs text-slate-500 mt-1">AI engines tracked</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">60s</p>
                    <p class="text-xs text-slate-500 mt-1">Audit time</p>
                </div>
            </div>
        </div>
        <p class="relative text-xs text-slate-600">© {{ date('Y') }} {{ config('app.name') }}</p>
    </div>

    {{-- Right: Form --}}
    <div class="flex-1 flex flex-col justify-center py-8 px-4 sm:px-6 lg:px-8 xl:px-16">
        <div class="w-full max-w-md mx-auto lg:mx-0">
            {{-- Mobile logo --}}
            <a href="{{ route('home') }}" class="flex items-center justify-center lg:justify-start gap-2 mb-8">
                <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 grid place-items-center text-white font-bold text-sm shadow-sm shadow-brand-600/25">C</div>
                <span class="font-bold text-slate-900 text-lg tracking-tight">{{ config('app.name') }}</span>
            </a>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                @yield('content')
            </div>
            @yield('below')
        </div>
    </div>
</div>
</body>
</html>
