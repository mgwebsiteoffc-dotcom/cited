<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'AI Visibility for Indian Brands') · {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'See which sources ChatGPT, Gemini and Perplexity actually read when they answer questions about your category — and get the work order to fix it.')">
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-white antialiased text-slate-800">

<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
            <div class="h-8 w-8 rounded-lg bg-brand-600 grid place-items-center text-white font-bold text-sm">C</div>
            <span class="font-semibold text-slate-900">{{ config('app.name') }}</span>
        </a>
        <nav class="hidden md:flex items-center gap-6 text-sm ml-6">
            <a href="{{ route('pricing') }}" class="text-slate-600 hover:text-slate-900">Pricing</a>
            <a href="{{ route('methodology') }}" class="text-slate-600 hover:text-slate-900">Methodology</a>
            <a href="{{ route('blog') }}" class="text-slate-600 hover:text-slate-900">Blog</a>
        </nav>
        <div class="ml-auto flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="tap inline-flex items-center px-4 rounded-lg bg-brand-600 text-white text-sm font-medium">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="tap hidden sm:inline-flex items-center px-3 text-sm text-slate-600">Log in</a>
                <a href="{{ route('audit') }}" class="tap inline-flex items-center px-4 rounded-lg bg-brand-600 text-white text-sm font-medium">Free audit</a>
            @endauth
            <button class="md:hidden tap grid place-items-center" onclick="document.getElementById('mnav').classList.toggle('hidden')" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <nav id="mnav" class="hidden md:hidden border-t border-slate-200 px-4 py-2 space-y-1">
        <a href="{{ route('pricing') }}" class="tap flex items-center text-sm text-slate-600">Pricing</a>
        <a href="{{ route('methodology') }}" class="tap flex items-center text-sm text-slate-600">Methodology</a>
        <a href="{{ route('blog') }}" class="tap flex items-center text-sm text-slate-600">Blog</a>
        <a href="{{ route('login') }}" class="tap flex items-center text-sm text-slate-600">Log in</a>
    </nav>
</header>

@yield('body')

<footer class="border-t border-slate-200 bg-slate-50 mt-16">
    <div class="max-w-6xl mx-auto px-4 py-10 grid sm:grid-cols-3 gap-8 text-sm">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <div class="h-7 w-7 rounded-lg bg-brand-600 grid place-items-center text-white font-bold text-xs">C</div>
                <span class="font-semibold text-slate-900">{{ config('app.name') }}</span>
            </div>
            <p class="text-slate-500 leading-relaxed">Earned AI visibility for Indian brands. Track what AI says, fix where it reads.</p>
        </div>
        <div>
            <h3 class="font-medium text-slate-900 mb-2">Product</h3>
            <ul class="space-y-1.5 text-slate-500">
                <li><a href="{{ route('pricing') }}" class="hover:text-slate-900">Pricing</a></li>
                <li><a href="{{ route('audit') }}" class="hover:text-slate-900">Free audit</a></li>
                <li><a href="{{ route('methodology') }}" class="hover:text-slate-900">Methodology</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-medium text-slate-900 mb-2">Company</h3>
            <ul class="space-y-1.5 text-slate-500">
                <li><a href="{{ route('blog') }}" class="hover:text-slate-900">Blog</a></li>
                <li><a href="{{ route('register') }}" class="hover:text-slate-900">Start trial</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-slate-200 py-4 text-center text-xs text-slate-400">
        © {{ date('Y') }} {{ config('app.name') }}. Prices in INR, GST extra.
    </div>
</footer>
</body>
</html>
