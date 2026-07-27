<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview · {{ $template->name }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 p-4 sm:p-8">
<div class="max-w-2xl mx-auto space-y-4">
    <div class="flex items-center justify-between">
        <h1 class="font-semibold text-slate-900">{{ $template->name }} — preview</h1>
        <a href="{{ route('admin.notifications.edit', $template) }}" class="text-sm text-brand-600 underline">Edit</a>
    </div>
    <p class="text-xs text-slate-500">Rendered with sample data. This is exactly what a recipient would see.</p>

    @if($template->email_enabled)
    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
            <p class="text-[11px] uppercase tracking-wide text-slate-400 font-medium">Email</p>
            <p class="text-sm font-semibold text-slate-900 mt-1">{{ $subject }}</p>
        </div>
        <div class="p-4 text-sm text-slate-700 leading-relaxed [&_a]:text-brand-600">{!! $html !!}</div>
    </div>
    @endif

    @if($template->whatsapp_enabled && $whatsapp)
    <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
            <p class="text-[11px] uppercase tracking-wide text-slate-400 font-medium">WhatsApp</p>
        </div>
        <div class="p-4" style="background:#e5ddd5;">
            <div class="max-w-xs rounded-xl rounded-tl-sm p-3 shadow-sm" style="background:#fff;">
                <pre class="text-sm text-slate-800 whitespace-pre-wrap font-sans leading-relaxed">{{ $whatsapp }}</pre>
                <p class="text-[10px] text-slate-400 text-right mt-1">{{ now()->format('H:i') }}</p>
            </div>
        </div>
    </div>
    @endif
</div>
</body>
</html>
