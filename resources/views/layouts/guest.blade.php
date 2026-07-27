<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-slate-50 antialiased">
<div class="min-h-full flex flex-col justify-center py-8 px-4">
    <div class="w-full max-w-md mx-auto">
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 mb-6">
            <div class="h-9 w-9 rounded-xl bg-brand-600 grid place-items-center text-white font-bold">C</div>
            <span class="text-lg font-semibold text-slate-900">{{ config('app.name') }}</span>
        </a>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-7">
            @yield('content')
        </div>
        @yield('below')
    </div>
</div>
</body>
</html>
