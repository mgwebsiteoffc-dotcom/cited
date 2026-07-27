@extends('layouts.app')
@section('title', 'Edit brand')
@section('heading', 'Edit ' . $project->brand_name)

@section('content')
<div class="max-w-2xl space-y-4">
    <form method="POST" action="{{ route('projects.update', $project) }}" class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Brand name</label>
            <input name="brand_name" value="{{ old('brand_name', $project->brand_name) }}" required class="w-full rounded-lg border-slate-300 py-2.5">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Domain</label>
            <input name="domain" value="{{ old('domain', $project->domain) }}" required class="w-full rounded-lg border-slate-300 py-2.5">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <input name="category" value="{{ old('category', $project->category) }}" class="w-full rounded-lg border-slate-300 py-2.5">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">City</label>
                <input name="city" value="{{ old('city', $project->city) }}" class="w-full rounded-lg border-slate-300 py-2.5">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Aliases</label>
            <textarea name="aliases" rows="2" class="w-full rounded-lg border-slate-300 py-2.5">{{ implode("\n", $project->aliases ?? []) }}</textarea>
        </div>
        <div class="pt-3 border-t border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900 mb-1">Brand contact</h3>
            <p class="text-xs text-slate-400 mb-3">Where reports and alerts are sent. Falls back to the workspace owner.</p>
            <div class="space-y-3">
                <input name="contact_name" value="{{ old('contact_name', $project->contact_name) }}" placeholder="Contact name" class="w-full rounded-lg border-slate-300 py-2.5">
                <input name="contact_email" type="email" value="{{ old('contact_email', $project->contact_email) }}" placeholder="Email" class="w-full rounded-lg border-slate-300 py-2.5">
                <input name="contact_phone" value="{{ old('contact_phone', $project->contact_phone) }}" placeholder="WhatsApp +91..." class="w-full rounded-lg border-slate-300 py-2.5">
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="notifications_enabled" value="1" @checked($project->notifications_enabled) class="rounded border-slate-300">
                    Send reports and alerts for this brand
                </label>
            </div>
        </div>

        <button class="tap px-5 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">Save changes</button>
    </form>

    <div class="rounded-2xl bg-white border border-slate-200 p-4">
        <h3 class="font-semibold text-slate-900 text-sm mb-3">Competitors</h3>
        <div class="space-y-2">
            @foreach($project->competitors as $c)
                <div class="flex items-center gap-2 text-sm p-2 rounded-lg bg-slate-50">
                    <span class="flex-1">{{ $c->name }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <form method="POST" action="{{ route('projects.destroy', $project) }}"
          onsubmit="return confirm('Delete this brand and all its data?')"
          class="rounded-2xl bg-rose-50 border border-rose-200 p-4">
        @csrf @method('DELETE')
        <h3 class="font-semibold text-rose-900 text-sm">Delete brand</h3>
        <p class="text-xs text-rose-700 mt-1 mb-3">Permanently removes all runs, citations and actions.</p>
        <button class="tap px-4 rounded-lg bg-rose-600 text-white text-sm font-medium">Delete</button>
    </form>
</div>
@endsection
