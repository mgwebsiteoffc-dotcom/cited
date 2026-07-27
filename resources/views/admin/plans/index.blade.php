@extends('layouts.admin')
@section('title', 'Plans')
@section('heading', 'Plans')
@section('actions')<a href="{{ route('admin.plans.create') }}" class="tap inline-flex items-center px-4 rounded-lg bg-brand-600 text-white text-sm font-medium">Add</a>@endsection

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
    @foreach($plans as $p)
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="font-semibold text-slate-900">{{ $p->name }}</h3>
                    <p class="text-xs text-slate-500">{{ $p->organizations_count }} subscriber(s)</p>
                </div>
                <div class="flex gap-1">
                    @if($p->is_featured)<span class="text-[10px] bg-brand-100 text-brand-700 px-2 py-0.5 rounded">FEATURED</span>@endif
                    @if(! $p->is_active)<span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded">OFF</span>@endif
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2">₹{{ number_format($p->price_inr) }}<span class="text-xs font-normal text-slate-500">/mo</span></p>
            <ul class="text-xs text-slate-600 space-y-1 mt-3">
                <li>{{ $p->max_prompts }} prompts · {{ $p->max_engines }} engines · {{ $p->cadenceLabel() }}</li>
                <li>{{ $p->runs_per_month }} runs/mo · {{ $p->max_projects }} brands</li>
                <li class="flex gap-2 flex-wrap pt-1">
                    @if($p->action_center)<span class="bg-slate-100 px-1.5 rounded">Actions</span>@endif
                    @if($p->white_label)<span class="bg-slate-100 px-1.5 rounded">White-label</span>@endif
                    @if($p->api_access)<span class="bg-slate-100 px-1.5 rounded">API</span>@endif
                    @if($p->is_agency)<span class="bg-slate-100 px-1.5 rounded">Agency</span>@endif
                </li>
            </ul>
            <div class="flex gap-2 mt-4">
                <a href="{{ route('admin.plans.edit', $p) }}" class="tap flex-1 inline-flex items-center justify-center rounded-lg border border-slate-300 text-sm">Edit</a>
                <form method="POST" action="{{ route('admin.plans.destroy', $p) }}" onsubmit="return confirm('Delete plan?')">@csrf @method('DELETE')
                    <button class="tap px-3 rounded-lg border border-rose-200 text-rose-600 text-sm">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
