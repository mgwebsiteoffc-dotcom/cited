@extends('layouts.admin')
@section('title', 'Users')
@section('heading', 'Users')
@section('actions')
<a href="{{ route('admin.users.create') }}" class="tap inline-flex items-center px-4 rounded-lg bg-brand-600 text-white text-sm font-medium">Add</a>
@endsection

@section('content')
<form class="mb-4 flex gap-2">
    <input name="q" value="{{ $q }}" placeholder="Search name or email" class="flex-1 rounded-lg border-slate-300 py-2.5 text-sm">
    <select name="role" class="rounded-lg border-slate-300 py-2.5 text-sm">
        <option value="">All roles</option>
        @foreach(['super_admin','owner','member'] as $r)
            <option value="{{ $r }}" @selected(request('role')===$r)>{{ $r }}</option>
        @endforeach
    </select>
    <button class="tap px-4 rounded-lg bg-slate-900 text-white text-sm">Go</button>
</form>

<div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
    @foreach($users as $u)
        <div class="p-3 flex items-center gap-3">
            <div class="h-9 w-9 rounded-full bg-brand-600 grid place-items-center text-white text-xs font-semibold shrink-0">{{ $u->initials() }}</div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-slate-900 truncate">{{ $u->name }}</p>
                <p class="text-xs text-slate-500 truncate">{{ $u->email }}</p>
                <p class="text-[11px] text-slate-400 truncate">{{ $u->organization?->name ?? 'No workspace' }}</p>
            </div>
            <div class="flex flex-col items-end gap-1 shrink-0">
                <span class="text-[10px] px-2 py-0.5 rounded {{ $u->role === 'super_admin' ? 'bg-purple-100 text-purple-700' : 'bg-slate-100 text-slate-600' }}">{{ $u->role }}</span>
                @if(! $u->is_active)<span class="text-[10px] px-2 py-0.5 rounded bg-rose-100 text-rose-700">disabled</span>@endif
            </div>
            <div class="flex gap-1 shrink-0">
                <a href="{{ route('admin.users.edit', $u) }}" class="tap grid place-items-center text-slate-400 hover:text-slate-700 px-1" aria-label="Edit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.4-9.4a2 2 0 112.8 2.8L11.8 15.8 8 17l1.2-3.8 9.4-9.4z"/></svg>
                </a>
                @if(! $u->isSuperAdmin())
                <form method="POST" action="{{ route('admin.users.impersonate', $u) }}">@csrf
                    <button class="tap grid place-items-center text-slate-400 hover:text-brand-600 px-1" title="Impersonate" aria-label="Impersonate">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" d="M2.5 12S5 5.5 12 5.5 21.5 12 21.5 12 19 18.5 12 18.5 2.5 12 2.5 12z"/></svg>
                    </button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Delete user?')">@csrf @method('DELETE')
                    <button class="tap grid place-items-center text-slate-400 hover:text-rose-600 px-1" aria-label="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 7l-.9 12.1a2 2 0 01-2 1.9H7.9a2 2 0 01-2-1.9L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
