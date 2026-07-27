<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ $tenant?->displayBrand() ?? config('app.name') }}</title>
    <meta name="theme-color" content="{{ $tenant?->displayColor() ?? '#4f46e5' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>:root { --brand: {{ $tenant?->displayColor() ?? '#4f46e5' }}; }</style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased">

@php
    $currentProject = $project ?? null;
    $navProjects = $navProjects ?? ($tenant?->projects()->where('is_active', true)->get() ?? collect());
@endphp

<div class="min-h-full flex flex-col lg:flex-row">

    {{-- ============ Sidebar (desktop) ============ --}}
    <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-white border-r border-slate-200">
        <div class="h-16 flex items-center gap-2 px-5 border-b border-slate-200">
            @if($tenant?->brand_logo)
                <img src="{{ asset('storage/'.$tenant->brand_logo) }}" alt="" class="h-8 w-auto">
            @else
                <div class="h-8 w-8 rounded-lg grid place-items-center text-white font-bold text-sm"
                     style="background: var(--brand)">
                    {{ strtoupper(substr($tenant?->displayBrand() ?? 'C', 0, 1)) }}
                </div>
            @endif
            <span class="font-semibold text-slate-900 truncate">{{ $tenant?->displayBrand() }}</span>
        </div>

        <nav class="flex-1 overflow-y-auto p-3 space-y-1">
            @include('layouts.partials.nav-links', ['project' => $currentProject, 'projects' => $navProjects])
        </nav>

        <div class="p-3 border-t border-slate-200">
            @include('layouts.partials.plan-widget')
        </div>
    </aside>

    {{-- ============ Main ============ --}}
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">

        {{-- Top bar --}}
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
            <div class="h-14 sm:h-16 px-4 flex items-center gap-3">
                <button type="button" class="lg:hidden tap -ml-2 grid place-items-center rounded-lg"
                        onclick="document.getElementById('mobileNav').classList.toggle('hidden')"
                        aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="min-w-0 flex-1">
                    <h1 class="text-base sm:text-lg font-semibold text-slate-900 truncate">@yield('heading', 'Dashboard')</h1>
                    @hasSection('subheading')
                        <p class="text-xs text-slate-500 truncate hidden sm:block">@yield('subheading')</p>
                    @endif
                </div>

                @yield('actions')

                <div class="relative">
                    <button onclick="document.getElementById('userMenu').classList.toggle('hidden')"
                            class="tap grid place-items-center rounded-full h-9 w-9 text-white text-xs font-semibold"
                            style="background: var(--brand)" aria-label="Account">
                        {{ auth()->user()->initials() }}
                    </button>
                    <div id="userMenu" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-slate-200 py-1 z-50">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <p class="text-sm font-medium text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('settings.index') }}" class="block px-4 py-2.5 text-sm hover:bg-slate-50">Settings</a>
                        <a href="{{ route('billing.index') }}" class="block px-4 py-2.5 text-sm hover:bg-slate-50">Billing</a>
                        @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm hover:bg-slate-50">Super admin</a>
                        @endif
                        @if(session('impersonator_id'))
                            <form method="POST" action="{{ route('impersonate.stop') }}">@csrf
                                <button class="w-full text-left px-4 py-2.5 text-sm text-amber-700 hover:bg-amber-50">Stop impersonating</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100">@csrf
                            <button class="w-full text-left px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50">Log out</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Mobile nav drawer --}}
            <div id="mobileNav" class="hidden lg:hidden border-t border-slate-200 bg-white max-h-[70vh] overflow-y-auto">
                <nav class="p-3 space-y-1">
                    @include('layouts.partials.nav-links', ['project' => $currentProject, 'projects' => $navProjects])
                </nav>
                <div class="p-3 border-t border-slate-200">@include('layouts.partials.plan-widget')</div>
            </div>
        </header>

        @php
            $devModeStrip = ! (app()->environment('production') && \App\Models\Setting::bool('notifications_live', false));
        @endphp
        @if($devModeStrip && auth()->user()?->isSuperAdmin())
            <div class="bg-amber-500 text-white text-xs text-center py-1.5 px-4 font-medium">
                Development mode — notifications are simulated, not delivered.
            </div>
        @endif

        {{-- Flash --}}
        <div class="px-4 pt-4 space-y-2">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </div>

        <main class="flex-1 p-4 pb-24 lg:pb-8 max-w-7xl w-full">
            @yield('content')
        </main>
    </div>
</div>

{{-- ============ Bottom tab bar (mobile only) ============ --}}
@if($currentProject)
<nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 safe-bottom">
    <div class="grid grid-cols-4">
        @php
            $tabs = [
                ['route' => route('projects.show', $currentProject), 'label' => 'Overview', 'active' => request()->routeIs('projects.show'),
                 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3'],
                ['route' => route('citations.index', $currentProject), 'label' => 'Sources', 'active' => request()->routeIs('citations.*'),
                 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101'],
                ['route' => route('actions.index', $currentProject), 'label' => 'Actions', 'active' => request()->routeIs('actions.*'),
                 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['route' => route('analytics.index', $currentProject), 'label' => 'Revenue', 'active' => request()->routeIs('analytics.*'),
                 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
            ];
        @endphp
        @foreach($tabs as $t)
            <a href="{{ $t['route'] }}"
               class="tap flex flex-col items-center justify-center gap-0.5 py-2 text-[11px] {{ $t['active'] ? 'font-semibold' : 'text-slate-500' }}"
               @if($t['active']) style="color: var(--brand)" @endif>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $t['icon'] }}"/>
                </svg>
                {{ $t['label'] }}
            </a>
        @endforeach
    </div>
</nav>
@endif

<script>
    document.addEventListener('click', function (e) {
        const menu = document.getElementById('userMenu');
        if (menu && !menu.classList.contains('hidden') && !e.target.closest('#userMenu') && !e.target.closest('[aria-label="Account"]')) {
            menu.classList.add('hidden');
        }
    });
</script>
@stack('scripts')
</body>
</html>
