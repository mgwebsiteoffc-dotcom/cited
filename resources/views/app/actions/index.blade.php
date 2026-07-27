@extends('layouts.app')
@section('title', 'Action center')
@section('heading', 'Action center')
@section('subheading', 'Ranked work orders — what to actually do')

@section('actions')
<form method="POST" action="{{ route('actions.regenerate', $project) }}">
    @csrf
    <button class="tap px-3 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700">Refresh</button>
</form>
@endsection

@section('content')
@php $navProjects = collect([$project]); @endphp

<div class="scroll-x -mx-4 px-4 mb-4">
    <div class="flex gap-2 w-max">
        @foreach(['open' => 'Open', 'in_progress' => 'In progress', 'done' => 'Done', 'all' => 'All'] as $k => $label)
            <a href="{{ route('actions.index', ['project' => $project, 'status' => $k]) }}"
               class="tap inline-flex items-center px-4 rounded-full text-xs font-medium border {{ $status === $k ? 'text-white border-transparent' : 'bg-white text-slate-600 border-slate-200' }}"
               @if($status === $k) style="background: var(--brand)" @endif>
                {{ $label }}@isset($counts[$k]) ({{ $counts[$k] }})@endisset
            </a>
        @endforeach
    </div>
</div>

<div class="space-y-3">
    @forelse($actions as $a)
        <details class="rounded-2xl bg-white border border-slate-200 overflow-hidden group">
            <summary class="p-4 cursor-pointer list-none">
                <div class="flex items-start gap-3">
                    <span class="text-[10px] px-2 py-1 rounded font-semibold shrink-0 {{ $a->impactColor() }}">
                        {{ strtoupper($a->impact) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-semibold text-slate-900 leading-snug">{{ $a->title }}</h3>
                        <div class="flex items-center gap-2 mt-1.5 text-[11px] text-slate-500 flex-wrap">
                            <span class="px-1.5 py-0.5 rounded text-white" style="background: {{ \App\Models\Citation::bucketColor($a->surface) }}">
                                {{ ucfirst($a->surface) }}
                            </span>
                            <span>{{ ucfirst($a->effort) }} effort</span>
                            @if($a->status !== 'open')
                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">{{ str_replace('_',' ', ucfirst($a->status)) }}</span>
                            @endif
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 shrink-0 group-open:rotate-180 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 9l-7 7-7-7"/></svg>
                </div>
            </summary>

            <div class="px-4 pb-4 border-t border-slate-100 pt-3">
                <p class="text-sm text-slate-600 whitespace-pre-line leading-relaxed">{{ $a->description }}</p>

                @if($a->asset)
                    <div class="mt-3 rounded-xl bg-slate-900 p-3 relative">
                        <p class="text-[10px] uppercase tracking-wide text-slate-400 mb-2 font-medium">Copy-paste work order</p>
                        <pre class="text-xs text-slate-100 whitespace-pre-wrap font-mono leading-relaxed">{{ $a->asset }}</pre>
                    </div>
                @endif

                @if($a->target_url)
                    <a href="{{ $a->target_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1 mt-3 text-xs font-medium" style="color: var(--brand)">
                        Open {{ parse_url($a->target_url, PHP_URL_HOST) }}
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                @endif

                <form method="POST" action="{{ route('actions.status', [$project, $a]) }}" class="flex gap-2 mt-4">
                    @csrf @method('PATCH')
                    <select name="status" class="flex-1 sm:flex-none rounded-lg border-slate-300 text-sm py-2">
                        @foreach(['open' => 'Open', 'in_progress' => 'In progress', 'done' => 'Done', 'dismissed' => 'Dismiss'] as $k => $v)
                            <option value="{{ $k }}" @selected($a->status === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <button class="tap px-4 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Update</button>
                </form>
            </div>
        </details>
    @empty
        <div class="rounded-2xl bg-white border border-slate-200 p-8 text-center">
            <p class="text-sm text-slate-500">No {{ $status }} actions.</p>
        </div>
    @endforelse
</div>
@endsection
