@php $p = $plan ?? null; @endphp
<div class="grid sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2"><label class="block text-sm text-slate-700 mb-1">Name</label>
        <input name="name" value="{{ old('name', $p?->name) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div class="sm:col-span-2"><label class="block text-sm text-slate-700 mb-1">Description</label>
        <input name="description" value="{{ old('description', $p?->description) }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Price ₹/month</label>
        <input type="number" name="price_inr" value="{{ old('price_inr', $p?->price_inr ?? 0) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Price ₹/year</label>
        <input type="number" name="price_inr_annual" value="{{ old('price_inr_annual', $p?->price_inr_annual ?? 0) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Max brands</label>
        <input type="number" name="max_projects" value="{{ old('max_projects', $p?->max_projects ?? 1) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Max prompts</label>
        <input type="number" name="max_prompts" value="{{ old('max_prompts', $p?->max_prompts ?? 25) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Max competitors</label>
        <input type="number" name="max_competitors" value="{{ old('max_competitors', $p?->max_competitors ?? 3) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Max engines (1-4)</label>
        <input type="number" name="max_engines" min="1" max="4" value="{{ old('max_engines', $p?->max_engines ?? 4) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Runs / month</label>
        <input type="number" name="runs_per_month" value="{{ old('runs_per_month', $p?->runs_per_month ?? 800) }}" required class="w-full rounded-lg border-slate-300 py-2.5">
        <p class="text-[11px] text-slate-400 mt-1">prompts × engines × samples × runs-per-month</p></div>
    <div><label class="block text-sm text-slate-700 mb-1">Cadence</label>
        <select name="cadence" class="w-full rounded-lg border-slate-300 py-2.5">
            @foreach(['weekly'=>'Weekly','twice_weekly'=>'2×/week','daily'=>'Daily'] as $k=>$v)
                <option value="{{ $k }}" @selected(old('cadence', $p?->cadence)===$k)>{{ $v }}</option>
            @endforeach
        </select></div>
    <div><label class="block text-sm text-slate-700 mb-1">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $p?->sort_order ?? 0) }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
</div>
<div class="grid grid-cols-2 gap-3 mt-4">
    @foreach(['action_center'=>'Action center','white_label'=>'White-label','api_access'=>'API access','is_agency'=>'Agency plan','is_active'=>'Active','is_featured'=>'Featured'] as $k=>$label)
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="{{ $k }}" value="1" @checked(old($k, $p?->$k ?? ($k==='is_active'))) class="rounded border-slate-300">
            {{ $label }}
        </label>
    @endforeach
</div>
