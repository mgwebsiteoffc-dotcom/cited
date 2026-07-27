@extends('layouts.app')
@section('title', 'Citation sources')
@section('heading', 'Citation sources')
@section('subheading', number_format($total) . ' cited sources across all tracked answers')

@section('content')
@php $navProjects = collect([$project]); @endphp

<div class="scroll-x -mx-4 px-4 mb-4">
    <div class="flex gap-2 w-max">
        <a href="{{ route('citations.index', $project) }}"
           class="tap inline-flex items-center px-3 rounded-full text-xs font-medium border {{ ! $bucket ? 'text-white border-transparent' : 'bg-white text-slate-600 border-slate-200' }}"
           @if(! $bucket) style="background: var(--brand)" @endif>
            All ({{ $total }})
        </a>
        @foreach($buckets as $b)
            <a href="{{ route('citations.index', ['project' => $project, 'bucket' => $b->surface_bucket]) }}"
               class="tap inline-flex items-center gap-1.5 px-3 rounded-full text-xs font-medium border whitespace-nowrap {{ $bucket === $b->surface_bucket ? 'text-white border-transparent' : 'bg-white text-slate-600 border-slate-200' }}"
               @if($bucket === $b->surface_bucket) style="background: {{ \App\Models\Citation::bucketColor($b->surface_bucket) }}" @endif>
                <span class="h-2 w-2 rounded-full" style="background: {{ \App\Models\Citation::bucketColor($b->surface_bucket) }}"></span>
                {{ \App\Models\Citation::buckets()[$b->surface_bucket] ?? $b->surface_bucket }} ({{ $b->n }})
            </a>
        @endforeach
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 divide-y divide-slate-100">
    @forelse($citations as $c)
        <div class="p-3 sm:p-4">
            <div class="flex items-start gap-3">
                <span class="mt-1 h-2.5 w-2.5 rounded-full shrink-0" style="background: {{ \App\Models\Citation::bucketColor($c->surface_bucket) }}"></span>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-sm font-medium text-slate-900">{{ $c->domain }}</span>
                        @if($c->is_influenceable)
                            <span class="text-[10px] bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded font-medium">YOU CAN FIX THIS</span>
                        @endif
                    </div>
                    <a href="{{ $c->url }}" target="_blank" rel="noopener nofollow"
                       class="text-xs text-slate-500 hover:underline break-all line-clamp-2">{{ $c->url }}</a>
                </div>
                <span class="text-sm font-semibold text-slate-700 tabular-nums shrink-0">{{ $c->n }}×</span>
            </div>
        </div>
    @empty
        <p class="p-8 text-center text-sm text-slate-400">No citations recorded yet. Run a sweep first.</p>
    @endforelse
</div>

<div class="mt-4">{{ $citations->links() }}</div>
@endsection
