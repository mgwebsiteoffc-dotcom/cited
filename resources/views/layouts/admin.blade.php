<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · Super Admin</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-slate-50 antialiased text-slate-800">

@php
    $adminNav = [
        ['route' => 'admin.dashboard',           'label' => 'Dashboard',     'match' => 'admin.dashboard',           'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
        ['route' => 'admin.organizations.index',  'label' => 'Workspaces',    'match' => 'admin.organizations.*',     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>'],
        ['route' => 'admin.users.index',          'label' => 'Users',         'match' => 'admin.users.*',             'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>'],
        ['route' => 'admin.plans.index',          'label' => 'Plans',         'match' => 'admin.plans.*',             'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>'],
        ['route' => 'admin.blog.index',           'label' => 'Blog',          'match' => 'admin.blog.*',              'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>'],
        ['route' => 'admin.leads.index',          'label' => 'Leads',         'match' => 'admin.leads.*',             'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>'],
        ['route' => 'admin.notifications.index',  'label' => 'Notifications', 'match' => 'admin.notifications.*',     'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>'],
        ['route' => 'admin.settings.index',       'label' => 'Settings',      'match' => 'admin.settings.*',          'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>'],
    ];
@endphp

<div class="min-h-full flex flex-col lg:flex-row">
    {{-- Sidebar --}}
    <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-white border-r border-slate-200">
        <div class="h-16 flex items-center gap-3 px-5 border-b border-slate-200">
            <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-brand-600 to-brand-700 grid place-items-center text-white font-bold text-sm shadow-sm shadow-brand-600/25">C</div>
            <div>
                <span class="font-bold text-slate-900 text-sm block leading-tight">{{ config('app.name') }}</span>
                <span class="text-[10px] text-slate-400 font-medium uppercase tracking-wider">Super Admin</span>
            </div>
        </div>
        <nav class="flex-1 p-3 space-y-0.5 overflow-y-auto">
            @foreach($adminNav as $n)
                <a href="{{ route($n['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs($n['match']) ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0 {{ request()->routeIs($n['match']) ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $n['icon'] !!}</svg>
                    {{ $n['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="p-3 border-t border-slate-200">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm text-slate-500 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                View site
            </a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm text-slate-500 hover:bg-rose-50 hover:text-rose-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Log out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        {{-- Top bar --}}
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="h-14 px-4 sm:px-6 flex items-center gap-3">
                <button class="lg:hidden tap -ml-2 grid place-items-center rounded-lg" onclick="document.getElementById('anav').classList.toggle('hidden')" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="font-semibold text-slate-900 text-base flex-1 truncate">@yield('heading', 'Dashboard')</h1>
                @yield('actions')
            </div>
            {{-- Mobile nav --}}
            <nav id="anav" class="hidden lg:hidden border-t border-slate-200 p-2 space-y-0.5 max-h-[60vh] overflow-y-auto">
                @foreach($adminNav as $n)
                    <a href="{{ route($n['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs($n['match']) ? 'bg-brand-50 text-brand-700 font-medium' : 'text-slate-600 hover:bg-slate-50' }}">
                        <svg class="w-5 h-5 shrink-0 {{ request()->routeIs($n['match']) ? 'text-brand-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $n['icon'] !!}</svg>
                        {{ $n['label'] }}
                    </a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}" class="pt-1 border-t border-slate-100">@csrf
                    <button class="flex items-center gap-3 w-full px-3 py-2.5 rounded-xl text-sm text-rose-600 hover:bg-rose-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Log out
                    </button>
                </form>
            </nav>
        </header>

        @php
            $devModeStrip = ! (app()->environment('production') && \App\Models\Setting::bool('notifications_live', false));
        @endphp
        @if($devModeStrip)
            <a href="{{ route('admin.settings.index', ['group' => 'notifications']) }}"
               class="block bg-amber-500 text-white text-xs text-center py-1.5 px-4 font-medium">
                Development mode — emails &amp; WhatsApp are simulated, not sent. Tap to configure.
            </a>
        @endif

        <div class="px-4 sm:px-6 pt-4 space-y-2">
            @if(session('success'))<div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800"><ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        </div>

        <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full">@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
