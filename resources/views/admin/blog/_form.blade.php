@php $p = $post ?? null; @endphp
<div class="space-y-5">
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Title *</label>
        <input name="title" value="{{ old('title', $p?->title) }}" required
               class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
               placeholder="Enter post title">
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Category</label>
            <select name="blog_category_id" class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors">
                <option value="">None</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('blog_category_id', $p?->blog_category_id)==$c->id)>{{ $c->name }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors">
                <option value="draft" @selected(old('status',$p?->status)==='draft')>Draft</option>
                <option value="published" @selected(old('status',$p?->status)==='published')>Published</option>
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Excerpt</label>
        <textarea name="excerpt" rows="2"
                  class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                  placeholder="Brief summary for previews and SEO">{{ old('excerpt', $p?->excerpt) }}</textarea>
    </div>

    {{-- Rich Text Editor --}}
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Body *</label>
        <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
        <div id="toolbar-container">
            <span class="ql-formats">
                <select class="ql-header">
                    <option selected>Normal</option>
                    <option value="1">Heading 1</option>
                    <option value="2">Heading 2</option>
                    <option value="3">Heading 3</option>
                </select>
            </span>
            <span class="ql-formats">
                <button class="ql-bold"></button>
                <button class="ql-italic"></button>
                <button class="ql-underline"></button>
                <button class="ql-strike"></button>
            </span>
            <span class="ql-formats">
                <select class="ql-color"></select>
                <select class="ql-background"></select>
            </span>
            <span class="ql-formats">
                <button class="ql-blockquote"></button>
                <button class="ql-code-block"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-list" value="ordered"></button>
                <button class="ql-list" value="bullet"></button>
                <button class="ql-indent" value="-1"></button>
                <button class="ql-indent" value="+1"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-link"></button>
                <button class="ql-image"></button>
                <button class="ql-video"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-clean"></button>
            </span>
        </div>
        <div id="quill-editor" style="min-height: 400px; border-top: none; border-radius: 0 0 0.5rem 0.5rem;">{!! old('body', $p?->body) !!}</div>
        <textarea id="blog-body-hidden" name="body" style="display:none;" required>{{ old('body', $p?->body) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Cover image URL</label>
        <input name="cover_image" value="{{ old('cover_image', $p?->cover_image) }}"
               class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
               placeholder="https://example.com/image.jpg">
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Meta title</label>
            <input name="meta_title" value="{{ old('meta_title', $p?->meta_title) }}"
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="SEO title (60 chars max)">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Meta description</label>
            <input name="meta_description" value="{{ old('meta_description', $p?->meta_description) }}"
                   class="w-full rounded-lg border border-slate-300 py-2.5 px-3 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors"
                   placeholder="SEO description (160 chars max)">
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var quill = new Quill('#quill-editor', {
        modules: {
            toolbar: '#toolbar-container'
        },
        theme: 'snow',
        placeholder: 'Write your blog post...',
    });

    // Sync Quill content to hidden textarea on change
    quill.on('text-change', function() {
        document.getElementById('blog-body-hidden').value = quill.root.innerHTML;
    });

    // Sync before form submit
    var form = document.getElementById('quill-editor').closest('form');
    if (form) {
        form.addEventListener('submit', function() {
            document.getElementById('blog-body-hidden').value = quill.root.innerHTML;
        });
    }
});
</script>
<style>
    #quill-editor { font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; font-size: 15px; line-height: 1.7; color: #334155; }
    #quill-editor h1, #quill-editor h2, #quill-editor h3 { color: #0f172a; font-weight: 700; }
    #quill-editor h2 { font-size: 1.5rem; margin-top: 1.5rem; margin-bottom: 0.75rem; }
    #quill-editor h3 { font-size: 1.25rem; margin-top: 1rem; margin-bottom: 0.5rem; }
    #quill-editor blockquote { border-left: 3px solid #c7d2fe; padding-left: 1rem; color: #64748b; font-style: italic; }
    .ql-toolbar.ql-snow { border: 1px solid #e2e8f0; border-radius: 0.5rem 0.5rem 0 0; background: #f8fafc; }
    .ql-container.ql-snow { border: 1px solid #e2e8f0; }
    .ql-editor { min-height: 400px; }
</style>
@endpush
