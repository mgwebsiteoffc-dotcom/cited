@extends('layouts.app')
@section('title', 'Brands')
@section('heading', 'All brands')

@section('actions')
    <a href="{{ route('projects.create') }}" class="tap inline-flex items-center px-3 sm:px-4 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">
        <span class="hidden sm:inline">Add brand</span><span class="sm:hidden">+</span>
    </a>
@endsection

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
    @forelse($projects as $p)
        <a href="{{ route('projects.show', $p) }}" class="rounded-2xl bg-white border border-slate-200 p-4 hover:border-slate-300 block">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <h3 class="font-semibold text-slate-900 truncate">{{ $p->brand_name }}</h3>
                    <p class="text-xs text-slate-500 truncate">{{ $p->domain }}</p>
                </div>
                <span class="text-lg font-bold shrink-0" style="color: var(--brand)">{{ number_format($p->latest_aiv, 0) }}</span>
            </div>
            <div class="flex items-center gap-3 mt-3 text-[11px] text-slate-400">
                <span>{{ $p->prompts()->count() }} prompts</span>
                <span>{{ $p->competitors()->count() }} competitors</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">
                {{ $p->last_run_at ? 'Last run '.$p->last_run_at->diffForHumans() : 'Never run' }}
            </p>
        </a>
    @empty
        <div class="col-span-full rounded-2xl bg-white border border-slate-200 p-8 text-center">
            <p class="text-sm text-slate-500">No brands yet.</p>
            <a href="{{ route('projects.create') }}" class="tap inline-flex items-center px-4 mt-3 rounded-lg text-white text-sm" style="background: var(--brand)">Add your first brand</a>
        </div>
    @endforelse
</div>
@endsection
