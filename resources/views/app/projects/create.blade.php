@extends('layouts.app')
@section('title', 'Add brand')
@section('heading', 'Add a brand')
@section('subheading', 'Under 2 minutes — we generate the prompt set for you')

@section('content')
<form method="POST" action="{{ route('projects.store') }}" class="max-w-2xl space-y-4">
    @csrf
    <div class="rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Brand name *</label>
            <input name="brand_name" value="{{ old('brand_name') }}" required
                   class="w-full rounded-lg border-slate-300 py-2.5" placeholder="e.g. Minimalist">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Website domain *</label>
            <input name="domain" value="{{ old('domain') }}" required
                   class="w-full rounded-lg border-slate-300 py-2.5" placeholder="beminimalist.co">
            <p class="text-xs text-slate-400 mt-1">Used to detect owned-domain citations.</p>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <input name="category" value="{{ old('category') }}" class="w-full rounded-lg border-slate-300 py-2.5" placeholder="face serum">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">City (for local intent)</label>
                <input name="city" value="{{ old('city') }}" class="w-full rounded-lg border-slate-300 py-2.5" placeholder="Ghaziabad">
            </div>
        </div>
        @if($verticals->count())
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Prompt corpus</label>
            <select name="vertical" class="w-full rounded-lg border-slate-300 py-2.5">
                <option value="">Auto-detect</option>
                @foreach($verticals as $v)
                    <option value="{{ $v }}">{{ ucwords(str_replace('_',' ', $v)) }}</option>
                @endforeach
            </select>
            <p class="text-xs text-slate-400 mt-1">Seeds India-specific buyer-intent prompts for this vertical.</p>
        </div>
        @endif
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Brand aliases</label>
            <textarea name="aliases" rows="2" class="w-full rounded-lg border-slate-300 py-2.5"
                      placeholder="Other spellings, one per line">{{ old('aliases') }}</textarea>
        </div>
        <div class="pt-3 border-t border-slate-100">
            <h3 class="text-sm font-semibold text-slate-900 mb-1">Brand contact (for reports & alerts)</h3>
            <p class="text-xs text-slate-400 mb-3">
                Reports and alerts go here. Leave blank and they go to the workspace owner instead —
                useful when you manage this brand on a client's behalf.
            </p>
            <div class="grid sm:grid-cols-3 gap-3">
                <input name="contact_name" value="{{ old('contact_name') }}" placeholder="Contact name" class="w-full rounded-lg border-slate-300 py-2.5">
                <input name="contact_email" type="email" value="{{ old('contact_email') }}" placeholder="Email" class="w-full rounded-lg border-slate-300 py-2.5">
                <input name="contact_phone" value="{{ old('contact_phone') }}" placeholder="WhatsApp +91..." class="w-full rounded-lg border-slate-300 py-2.5">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Competitors</label>
            <textarea name="competitors" rows="3" class="w-full rounded-lg border-slate-300 py-2.5"
                      placeholder="One per line — max {{ $org->plan?->max_competitors ?? 3 }} on your plan">{{ old('competitors') }}</textarea>
            <p class="text-xs text-slate-400 mt-1">Tracked from the same runs, so they cost nothing extra.</p>
        </div>
    </div>
    <button class="tap w-full sm:w-auto px-6 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">
        Create brand & generate prompts
    </button>
</form>
@endsection
