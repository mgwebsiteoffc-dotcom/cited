<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    {{-- Primary Meta Tags --}}
    <title>@yield('title', 'AI Visibility Platform — Track & Fix Brand Citations in AI Search') · {{ config('app.name') }}</title>
    <meta name="title" content="@yield('title', 'AI Visibility Platform — Track & Fix Brand Citations in AI Search') · {{ config('app.name') }}">
    <meta name="description" content="@yield('meta_description', 'Track what ChatGPT, Gemini, Perplexity & Google AI say about your brand. See which sources AI reads, find citation gaps, and get actionable work orders to boost your AI search visibility.')">
    <meta name="keywords" content="@yield('meta_keywords', 'AI visibility, AI search, ChatGPT citations, Perplexity citations, Gemini citations, AI SEO, GEO, Generative Engine Optimization, AI brand monitoring, AI search optimization, citation tracking')">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="{{ config('app.name') }}">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('title', 'AI Visibility Platform') · {{ config('app.name') }}">
    <meta property="og:description" content="@yield('meta_description', 'Track what ChatGPT, Gemini, Perplexity & Google AI say about your brand. See which sources AI reads and get actionable work orders.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.png'))">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:locale" content="en_US">

    {{-- Twitter --}}
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="@yield('canonical', url()->current())">
    <meta property="twitter:title" content="@yield('title', 'AI Visibility Platform') · {{ config('app.name') }}">
    <meta property="twitter:description" content="@yield('meta_description', 'Track what ChatGPT, Gemini, Perplexity & Google AI say about your brand.')">
    <meta property="twitter:image" content="@yield('og_image', asset('images/og-default.png'))">

    {{-- Additional SEO / AEO / GEO Meta --}}
    <meta name="geo.region" content="IN">
    <meta name="geo.placename" content="India">
    <meta name="language" content="English">
    <meta name="revisit-after" content="3 days">
    <meta name="rating" content="general">

    {{-- JSON-LD: Organization --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "{{ config('app.name') }}",
        "url": "{{ url('/') }}",
        "description": "AI visibility platform that tracks brand citations across ChatGPT, Gemini, Perplexity and Google AI Overviews.",
        "sameAs": [],
        "contactPoint": {
            "@@type": "ContactPoint",
            "contactType": "sales",
            "email": "hello@getcited.io"
        }
    }
    </script>

    {{-- JSON-LD: WebSite with SearchAction --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "{{ config('app.name') }}",
        "url": "{{ url('/') }}",
        "potentialAction": {
            "@@type": "SearchAction",
            "target": "{{ url('/blog') }}?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
    }
    </script>

    {{-- JSON-LD: SoftwareApplication --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "SoftwareApplication",
        "name": "{{ config('app.name') }}",
        "applicationCategory": "BusinessApplication",
        "operatingSystem": "Web",
        "offers": {
            "@@type": "AggregateOffer",
            "priceCurrency": "INR",
            "lowPrice": "0",
            "highPrice": "75000",
            "offerCount": "5"
        },
        "description": "AI visibility platform for brands and agencies. Track AI citations, diagnose gaps, and fix your presence across ChatGPT, Gemini, Perplexity and Google AI Overviews.",
        "url": "{{ url('/') }}"
    }
    </script>

    @yield('structured_data')

    @vite(['resources/css/app.css'])
    @stack('head')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full bg-white antialiased text-slate-800">

<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/60" role="banner">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0" aria-label="{{ config('app.name') }} Home">
            <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 grid place-items-center text-white font-bold text-sm shadow-sm shadow-brand-600/25">C</div>
            <span class="font-bold text-slate-900 text-lg tracking-tight">{{ config('app.name') }}</span>
        </a>

        <nav class="hidden lg:flex items-center gap-1 ml-8" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-50 transition-colors">Home</a>
            <a href="{{ route('pricing') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-50 transition-colors">Pricing</a>
            <a href="{{ route('methodology') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-50 transition-colors">Methodology</a>
            <a href="{{ route('blog') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-50 transition-colors">Blog</a>
        </nav>

        <div class="ml-auto flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="tap inline-flex items-center px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="tap hidden sm:inline-flex items-center px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">Log in</a>
                <a href="{{ route('audit') }}" class="tap inline-flex items-center px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition-colors shadow-sm">Free audit</a>
            @endauth
            <button class="lg:hidden tap grid place-items-center rounded-lg hover:bg-slate-100 transition-colors" onclick="document.getElementById('mnav').classList.toggle('hidden'); this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') === 'true' ? 'false' : 'true')" aria-label="Menu" aria-expanded="false">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <nav id="mnav" class="hidden lg:hidden border-t border-slate-200/60 px-4 py-3 space-y-1 bg-white" aria-label="Mobile navigation">
        <a href="{{ route('home') }}" class="tap flex items-center px-3 py-2 text-sm font-medium text-slate-700 rounded-lg hover:bg-slate-50">Home</a>
        <a href="{{ route('pricing') }}" class="tap flex items-center px-3 py-2 text-sm font-medium text-slate-700 rounded-lg hover:bg-slate-50">Pricing</a>
        <a href="{{ route('methodology') }}" class="tap flex items-center px-3 py-2 text-sm font-medium text-slate-700 rounded-lg hover:bg-slate-50">Methodology</a>
        <a href="{{ route('blog') }}" class="tap flex items-center px-3 py-2 text-sm font-medium text-slate-700 rounded-lg hover:bg-slate-50">Blog</a>
        <div class="border-t border-slate-100 pt-2 mt-2">
            @guest
                <a href="{{ route('login') }}" class="tap flex items-center px-3 py-2 text-sm font-medium text-slate-700 rounded-lg hover:bg-slate-50">Log in</a>
                <a href="{{ route('audit') }}" class="tap flex items-center justify-center px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold mt-1">Free audit</a>
            @endguest
        </div>
    </nav>
</header>

<main role="main">
@yield('body')
</main>

<footer class="border-t border-slate-200 bg-slate-950 mt-0" role="contentinfo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 grid place-items-center text-white font-bold text-sm">C</div>
                    <span class="font-bold text-white text-lg tracking-tight">{{ config('app.name') }}</span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">AI visibility platform for brands and agencies. Track what AI says, fix where it reads.</p>
                <div class="flex gap-3 mt-4">
                    <a href="#" class="h-9 w-9 rounded-lg bg-slate-800 hover:bg-slate-700 grid place-items-center text-slate-400 hover:text-white transition-colors" aria-label="Twitter">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" class="h-9 w-9 rounded-lg bg-slate-800 hover:bg-slate-700 grid place-items-center text-slate-400 hover:text-white transition-colors" aria-label="LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm mb-4">Product</h3>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('audit') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Free Audit</a></li>
                    <li><a href="{{ route('pricing') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Pricing</a></li>
                    <li><a href="{{ route('methodology') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Methodology</a></li>
                    <li><a href="{{ route('register') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Start Trial</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm mb-4">Resources</h3>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('blog') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Blog</a></li>
                    <li><a href="{{ route('methodology') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Documentation</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white text-sm transition-colors">Case Studies</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white text-sm transition-colors">API Reference</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-semibold text-sm mb-4">Company</h3>
                <ul class="space-y-2.5">
                    <li><a href="#" class="text-slate-400 hover:text-white text-sm transition-colors">About</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white text-sm transition-colors">Contact</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white text-sm transition-colors">Privacy Policy</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white text-sm transition-colors">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-slate-500 text-xs">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p class="text-slate-600 text-xs">Made for brands that want to be cited, not just indexed.</p>
        </div>
    </div>
</footer>

{{-- FAQ Schema Helper (for AEO) --}}
@hasSection('faq_schema')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "FAQPage",
    "mainEntity": [@yield('faq_schema')]
}
</script>
@endif

</body>
</html>
