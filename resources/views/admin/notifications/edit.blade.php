@extends('layouts.admin')
@section('title', 'Edit template')
@section('heading', $template->name)

@section('content')
@include('admin.partials.delivery-banner', ['isLive' => $isLive, 'simulationReason' => $simulationReason])

<div class="grid lg:grid-cols-3 gap-4">
    <form method="POST" action="{{ route('admin.notifications.update', $template) }}"
          class="lg:col-span-2 rounded-2xl bg-white border border-slate-200 p-4 space-y-4">
        @csrf @method('PUT')

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                <input name="name" value="{{ old('name', $template->name) }}" required class="w-full rounded-lg border-slate-300 py-2.5">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Channel</label>
                <select name="channel" class="w-full rounded-lg border-slate-300 py-2.5">
                    @foreach(['both' => 'Email + WhatsApp', 'email' => 'Email only', 'whatsapp' => 'WhatsApp only'] as $k => $v)
                        <option value="{{ $k }}" @selected($template->channel === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <input name="description" value="{{ old('description', $template->description) }}" class="w-full rounded-lg border-slate-300 py-2.5">
        </div>

        <div class="flex gap-4 pt-1">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="email_enabled" value="1" @checked($template->email_enabled) class="rounded border-slate-300"> Email enabled
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="whatsapp_enabled" value="1" @checked($template->whatsapp_enabled) class="rounded border-slate-300"> WhatsApp enabled
            </label>
        </div>

        <div class="pt-3 border-t border-slate-100">
            <h3 class="font-semibold text-slate-900 text-sm mb-3">Email</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm text-slate-700 mb-1">Subject</label>
                    <input name="subject" value="{{ old('subject', $template->subject) }}" class="w-full rounded-lg border-slate-300 py-2.5">
                </div>
                <div>
                    <label class="block text-sm text-slate-700 mb-1">Body (HTML)</label>
                    <textarea name="body_html" rows="14" class="w-full rounded-lg border-slate-300 py-2.5 font-mono text-xs">{{ old('body_html', $template->body_html) }}</textarea>
                    <p class="text-xs text-slate-400 mt-1">Wrapped in a responsive shell automatically. Use inline styles only.</p>
                </div>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100">
            <h3 class="font-semibold text-slate-900 text-sm mb-3">WhatsApp</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm text-slate-700 mb-1">Message body</label>
                    <textarea name="whatsapp_body" rows="7" class="w-full rounded-lg border-slate-300 py-2.5 text-sm">{{ old('whatsapp_body', $template->whatsapp_body) }}</textarea>
                    <p class="text-xs text-slate-400 mt-1">*bold* _italic_ ~strike~. Keep it short — WhatsApp truncates long text.</p>
                </div>
                <div>
                    <label class="block text-sm text-slate-700 mb-1">Meta approved template name</label>
                    <input name="whatsapp_template_name" value="{{ old('whatsapp_template_name', $template->whatsapp_template_name) }}"
                           class="w-full rounded-lg border-slate-300 py-2.5" placeholder="e.g. visibility_report_v1">
                    <p class="text-xs text-slate-400 mt-1">
                        Required to message contacts outside the 24-hour window. Leave blank for free-form
                        replies to active conversations.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex gap-2 pt-2">
            <button class="tap px-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Save template</button>
            <a href="{{ route('admin.notifications.preview', $template) }}" target="_blank"
               class="tap px-4 inline-flex items-center rounded-lg border border-slate-300 text-sm">Preview</a>
        </div>
    </form>

    <div class="space-y-4">
        <div class="rounded-2xl bg-white border border-slate-200 p-4">
            <h3 class="font-semibold text-slate-900 text-sm mb-2">Available variables</h3>
            <p class="text-xs text-slate-500 mb-3">Click to copy. Unknown placeholders render as empty.</p>
            <div class="flex flex-wrap gap-1.5">
                @foreach(($template->variables ?? []) as $v)
                    @php $token = '{{ '.$v.' }}'; @endphp
                    <code class="text-[11px] bg-slate-100 hover:bg-slate-200 cursor-pointer px-2 py-1 rounded"
                          data-token="{{ $token }}"
                          onclick="navigator.clipboard && navigator.clipboard.writeText(this.dataset.token)">{{ $token }}</code>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('admin.notifications.test', $template) }}"
              class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
            @csrf
            <h3 class="font-semibold text-slate-900 text-sm mb-1">Send test</h3>
            <p class="text-xs text-slate-500 mb-3">Uses sample data. Falls back to the test recipients in Settings.</p>
            <input name="email" type="email" placeholder="Test email" class="w-full rounded-lg border-slate-300 py-2.5 text-sm mb-2">
            <input name="phone" placeholder="Test phone (+91...)" class="w-full rounded-lg border-slate-300 py-2.5 text-sm mb-2">
            <button class="tap w-full rounded-lg bg-slate-900 text-white text-sm">Send test</button>
        </form>
    </div>
</div>
@endsection
