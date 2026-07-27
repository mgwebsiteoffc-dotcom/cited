<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'Admin') · Super Admin</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-slate-100 antialiased text-slate-800">

@php
    $adminNav = [
        ['route' => 'admin.dashboard',          'label' => 'Dashboard',    'match' => 'admin.dashboard'],
        ['route' => 'admin.organizations.index','label' => 'Workspaces',   'match' => 'admin.organizations.*'],
        ['route' => 'admin.users.index',        'label' => 'Users',        'match' => 'admin.users.*'],
        ['route' => 'admin.plans.index',        'label' => 'Plans',        'match' => 'admin.plans.*'],
        ['route' => 'admin.blog.index',         'label' => 'Blog',         'match' => 'admin.blog.*'],
        ['route' => 'admin.leads.index',        'label' => 'Leads',        'match' => 'admin.leads.*'],
        ['route' => 'admin.notifications.index','label' => 'Notifications','match' => 'admin.notifications.*'],
        ['route' => 'admin.settings.index',     'label' => 'Settings',     'match' => 'admin.settings.*'],
    ];
@endphp

<div class="min-h-full flex flex-col lg:flex-row">
    <aside class="hidden lg:flex lg:w-60 lg:flex-col lg:fixed lg:inset-y-0 bg-slate-900">
        <div class="h-16 flex items-center gap-2 px-5 border-b border-slate-800">
            <div class="h-8 w-8 rounded-lg bg-brand-600 grid place-items-center text-white font-bold text-sm">C</div>
            <span class="font-semibold text-white text-sm">Super Admin</span>
        </div>
        <nav class="flex-1 p-3 space-y-1">
            @foreach($adminNav as $n)
                <a href="{{ route($n['route']) }}"
                   class="tap flex items-center px-3 rounded-lg text-sm {{ request()->routeIs($n['match']) ? 'bg-slate-800 text-white font-medium' : 'text-slate-400 hover:text-white hover:bg-slate-800' }}">
                    {{ $n['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="p-3 border-t border-slate-800">
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="tap w-full text-left px-3 rounded-lg text-sm text-slate-400 hover:text-white">Log out</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 lg:pl-60 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200">
            <div class="h-14 px-4 flex items-center gap-3">
                <button class="lg:hidden tap -ml-2 grid place-items-center" onclick="document.getElementById('anav').classList.toggle('hidden')" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="font-semibold text-slate-900 flex-1 truncate">@yield('heading', 'Dashboard')</h1>
                @yield('actions')
            </div>
            <nav id="anav" class="hidden lg:hidden border-t border-slate-200 p-2 space-y-1">
                @foreach($adminNav as $n)
                    <a href="{{ route($n['route']) }}" class="tap flex items-center px-3 rounded-lg text-sm {{ request()->routeIs($n['match']) ? 'bg-slate-100 font-medium' : 'text-slate-600' }}">{{ $n['label'] }}</a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}" class="pt-1 border-t border-slate-100">@csrf
                    <button class="tap w-full text-left px-3 text-sm text-rose-600">Log out</button>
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

        <div class="px-4 pt-4 space-y-2">
            @if(session('success'))<div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800"><ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        </div>

        <main class="flex-1 p-4 max-w-7xl w-full">@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
