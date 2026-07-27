@php $p = $post ?? null; @endphp
<div class="space-y-4">
    <div><label class="block text-sm text-slate-700 mb-1">Title *</label>
        <input name="title" value="{{ old('title', $p?->title) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="block text-sm text-slate-700 mb-1">Category</label>
            <select name="blog_category_id" class="w-full rounded-lg border-slate-300 py-2.5">
                <option value="">None</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('blog_category_id', $p?->blog_category_id)==$c->id)>{{ $c->name }}</option>@endforeach
            </select></div>
        <div><label class="block text-sm text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full rounded-lg border-slate-300 py-2.5">
                <option value="draft" @selected(old('status',$p?->status)==='draft')>Draft</option>
                <option value="published" @selected(old('status',$p?->status)==='published')>Published</option>
            </select></div>
    </div>
    <div><label class="block text-sm text-slate-700 mb-1">Excerpt</label>
        <textarea name="excerpt" rows="2" class="w-full rounded-lg border-slate-300 py-2.5">{{ old('excerpt', $p?->excerpt) }}</textarea></div>
    <div><label class="block text-sm text-slate-700 mb-1">Body (HTML) *</label>
        <textarea name="body" rows="16" required class="w-full rounded-lg border-slate-300 py-2.5 font-mono text-sm">{{ old('body', $p?->body) }}</textarea></div>
    <div><label class="block text-sm text-slate-700 mb-1">Cover image URL</label>
        <input name="cover_image" value="{{ old('cover_image', $p?->cover_image) }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div><label class="block text-sm text-slate-700 mb-1">Meta title</label>
            <input name="meta_title" value="{{ old('meta_title', $p?->meta_title) }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
        <div><label class="block text-sm text-slate-700 mb-1">Meta description</label>
            <input name="meta_description" value="{{ old('meta_description', $p?->meta_description) }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
    </div>
</div>
