@php
    $projects = $projects ?? collect();
    $active = 'bg-slate-100 text-slate-900 font-medium';
    $idle   = 'text-slate-600 hover:bg-slate-50';
@endphp

@if($projects->count() > 1)
    <div class="px-3 pt-1 pb-2">
        <label class="text-[11px] uppercase tracking-wide text-slate-400 font-medium">Brand</label>
        <select onchange="if(this.value) window.location=this.value"
                class="mt-1 w-full rounded-lg border-slate-300 text-sm py-2">
            @foreach($projects as $p)
                <option value="{{ route('projects.show', $p) }}" @selected($project && $p->id === $project->id)>
                    {{ $p->brand_name }}
                </option>
            @endforeach
        </select>
    </div>
@endif

@if($project)
    <a href="{{ route('projects.show', $project) }}"
       class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('projects.show') ? $active : $idle }}">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3 12l2-2 7-7 7 7 2 2M5 10v10h14V10"/></svg>
        Overview
    </a>
    <a href="{{ route('citations.index', $project) }}"
       class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('citations.*') ? $active : $idle }}">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13.8 10.2a4 4 0 00-5.6 0l-4 4a4 4 0 105.6 5.7l1.1-1.1"/><path stroke-linecap="round" d="M10.2 13.8a4 4 0 005.6 0l4-4a4 4 0 10-5.6-5.7l-1.1 1.1"/></svg>
        Citation sources
    </a>
    <a href="{{ route('actions.index', $project) }}"
       class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('actions.*') ? $active : $idle }}">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Action center
        @php $openCount = $project->actions()->whereIn('status',['open','in_progress'])->count(); @endphp
        @if($openCount)
            <span class="ml-auto text-[11px] bg-rose-100 text-rose-700 rounded-full px-2 py-0.5">{{ $openCount }}</span>
        @endif
    </a>
    <a href="{{ route('prompts.index', $project) }}"
       class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('prompts.*') ? $active : $idle }}">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 12c0 4.4-4 8-9 8a9.9 9.9 0 01-4.3-.9L3 20l1.4-3.7A7.9 7.9 0 013 12c0-4.4 4-8 9-8s9 3.6 9 8z"/></svg>
        Prompts
    </a>
    <a href="{{ route('analytics.index', $project) }}"
       class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('analytics.*') ? $active : $idle }}">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
        AI revenue
    </a>
    <a href="{{ route('reports.show', $project) }}"
       class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('reports.*') ? $active : $idle }}">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 17v-6m3 6V7m3 10v-4M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
        Client report
    </a>

    <div class="pt-3 mt-2 border-t border-slate-200"></div>
@endif

<a href="{{ route('projects.index') }}"
   class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('projects.index') ? $active : $idle }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
    All brands
</a>
<a href="{{ route('billing.index') }}"
   class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('billing.*') ? $active : $idle }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
    Billing
</a>
<a href="{{ route('settings.index') }}"
   class="tap flex items-center gap-3 px-3 rounded-lg text-sm {{ request()->routeIs('settings.*') ? $active : $idle }}">
    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M10.3 4.3a2 2 0 013.4 0l.6 1a2 2 0 002.3 1l1.1-.3a2 2 0 012.3 2.8l-.5 1a2 2 0 000 2.4l.5 1a2 2 0 01-2.3 2.8l-1.1-.3a2 2 0 00-2.3 1l-.6 1a2 2 0 01-3.4 0l-.6-1a2 2 0 00-2.3-1l-1.1.3a2 2 0 01-2.3-2.8l.5-1a2 2 0 000-2.4l-.5-1a2 2 0 012.3-2.8l1.1.3a2 2 0 002.3-1l.6-1z"/><circle cx="12" cy="12" r="2.5"/></svg>
    Settings
</a>
