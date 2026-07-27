@extends('layouts.app')
@section('title', 'Prompts')
@section('heading', 'Prompts')
@section('subheading', $project->brand_name . ' · ' . $prompts->where('is_active', true)->count() . ' active of ' . ($plan->max_prompts ?? '∞'))

@section('content')
@php $navProjects = collect([$project]); @endphp

<div class="rounded-2xl bg-white border border-slate-200 p-4 mb-4">
    <h2 class="font-semibold text-slate-900 text-sm mb-3">Add a prompt</h2>
    <form method="POST" action="{{ route('prompts.store', $project) }}" class="space-y-3 sm:space-y-0 sm:flex sm:gap-2">
        @csrf
        <input name="text" required placeholder="best face serum for oily skin in India"
               class="flex-1 rounded-lg border-slate-300 py-2.5 text-sm">
        <select name="cluster" class="rounded-lg border-slate-300 py-2.5 text-sm w-full sm:w-auto">
            @foreach(\App\Models\Prompt::clusters() as $k => $label)
                <option value="{{ $k }}">{{ $label }}</option>
            @endforeach
        </select>
        <button class="tap w-full sm:w-auto px-4 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Add</button>
    </form>
    <p class="text-xs text-slate-400 mt-2">
        Balance clusters: ~30% discovery, 25% comparison, 20% use-case, 15% price, 10% trust.
        Skewed sets produce meaningless scores.
    </p>
</div>

@foreach(\App\Models\Prompt::clusters() as $key => $label)
    @php $group = $prompts->where('cluster', $key); @endphp
    @if($group->count())
        <section class="mb-4">
            <h3 class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2 px-1">
                {{ $label }} <span class="text-slate-400 font-normal">({{ $group->count() }})</span>
            </h3>
            <div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
                @foreach($group as $p)
                    <div class="p-3 flex items-start gap-3">
                        <form method="POST" action="{{ route('prompts.toggle', [$project, $p]) }}" class="shrink-0 pt-0.5">
                            @csrf @method('PATCH')
                            <button class="tap grid place-items-center" aria-label="Toggle">
                                <span class="h-5 w-5 rounded border-2 grid place-items-center {{ $p->is_active ? 'border-transparent' : 'border-slate-300' }}"
                                      @if($p->is_active) style="background: var(--brand)" @endif>
                                    @if($p->is_active)
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
                                    @endif
                                </span>
                            </button>
                        </form>
                        <p class="flex-1 text-sm {{ $p->is_active ? 'text-slate-800' : 'text-slate-400 line-through' }}">{{ $p->text }}</p>
                        <form method="POST" action="{{ route('prompts.destroy', [$project, $p]) }}" class="shrink-0">
                            @csrf @method('DELETE')
                            <button class="tap text-slate-300 hover:text-rose-500 grid place-items-center" aria-label="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 7l-.9 12.1a2 2 0 01-2 1.9H7.9a2 2 0 01-2-1.9L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endforeach

<form method="POST" action="{{ route('projects.run', $project) }}" class="mt-4">
    @csrf
    <button class="tap w-full sm:w-auto px-6 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">
        Run sweep now
    </button>
</form>
@endsection
