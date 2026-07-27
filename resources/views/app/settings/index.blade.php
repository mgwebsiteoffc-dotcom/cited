@extends('layouts.app')
@section('title', 'Settings')
@section('heading', 'Settings')

@section('content')
<div class="max-w-2xl space-y-4">

    <form method="POST" action="{{ route('settings.profile') }}" class="rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
        @csrf @method('PUT')
        <h2 class="font-semibold text-slate-900 text-sm">Your profile</h2>
        <div>
            <label class="block text-sm text-slate-700 mb-1">Name</label>
            <input name="name" value="{{ auth()->user()->name }}" class="w-full rounded-lg border-slate-300 py-2.5">
        </div>
        <div>
            <label class="block text-sm text-slate-700 mb-1">Phone</label>
            <input name="phone" value="{{ auth()->user()->phone }}" class="w-full rounded-lg border-slate-300 py-2.5">
        </div>
        <button class="tap px-4 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Save</button>
    </form>

    <form method="POST" action="{{ route('settings.password') }}" class="rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
        @csrf @method('PUT')
        <h2 class="font-semibold text-slate-900 text-sm">Change password</h2>
        <input type="password" name="current_password" placeholder="Current password" class="w-full rounded-lg border-slate-300 py-2.5">
        <input type="password" name="password" placeholder="New password" class="w-full rounded-lg border-slate-300 py-2.5">
        <input type="password" name="password_confirmation" placeholder="Confirm new password" class="w-full rounded-lg border-slate-300 py-2.5">
        <button class="tap px-4 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Update password</button>
    </form>

    <form method="POST" action="{{ route('settings.branding') }}" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
        @csrf @method('PUT')
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-slate-900 text-sm">White-label branding</h2>
            @if(! $org->whiteLabelEnabled())
                <span class="text-[10px] bg-amber-100 text-amber-700 px-2 py-0.5 rounded font-medium">AGENCY PLAN</span>
            @endif
        </div>
        <p class="text-xs text-slate-500">Your clients see your brand, not ours.</p>
        <div>
            <label class="block text-sm text-slate-700 mb-1">Brand name</label>
            <input name="brand_name" value="{{ $org->brand_name }}" @disabled(! $org->whiteLabelEnabled())
                   class="w-full rounded-lg border-slate-300 py-2.5 disabled:bg-slate-50">
        </div>
        <div>
            <label class="block text-sm text-slate-700 mb-1">Accent colour</label>
            <input type="color" name="brand_color" value="{{ $org->brand_color }}" @disabled(! $org->whiteLabelEnabled())
                   class="h-11 w-20 rounded-lg border-slate-300">
        </div>
        <div>
            <label class="block text-sm text-slate-700 mb-1">Logo</label>
            <input type="file" name="logo" accept="image/*" @disabled(! $org->whiteLabelEnabled())
                   class="w-full text-sm text-slate-600">
        </div>
        <button @disabled(! $org->whiteLabelEnabled())
                class="tap px-4 rounded-lg text-white text-sm font-medium disabled:opacity-40" style="background: var(--brand)">Save branding</button>
    </form>

    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <h2 class="font-semibold text-slate-900 text-sm mb-1">Team</h2>
        <p class="text-xs text-slate-500 mb-3">Seats are unlimited on every plan.</p>
        <div class="space-y-2 mb-4">
            @foreach($members as $m)
                <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50">
                    <div class="h-8 w-8 rounded-full grid place-items-center text-white text-[10px] font-semibold" style="background: var(--brand)">{{ $m->initials() }}</div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-slate-900 truncate">{{ $m->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $m->email }}</p>
                    </div>
                    <span class="text-[10px] bg-slate-200 text-slate-600 px-2 py-0.5 rounded">{{ $m->role }}</span>
                    @if($m->id !== auth()->id() && auth()->user()->role === 'owner')
                        <form method="POST" action="{{ route('settings.members.remove', $m) }}">@csrf @method('DELETE')
                            <button class="tap text-slate-400 hover:text-rose-500 grid place-items-center" aria-label="Remove">×</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
        @if(auth()->user()->role === 'owner')
        <form method="POST" action="{{ route('settings.members.invite') }}" class="space-y-2 pt-3 border-t border-slate-100">
            @csrf
            <input name="name" placeholder="Name" class="w-full rounded-lg border-slate-300 py-2.5 text-sm">
            <input name="email" type="email" placeholder="Email" class="w-full rounded-lg border-slate-300 py-2.5 text-sm">
            <input name="password" type="password" placeholder="Temp password" class="w-full rounded-lg border-slate-300 py-2.5 text-sm">
            <button class="tap px-4 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Add member</button>
        </form>
        @endif
    </div>
</div>
@endsection
