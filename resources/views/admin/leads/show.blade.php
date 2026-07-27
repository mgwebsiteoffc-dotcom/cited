@extends('layouts.admin')
@section('title','Lead')
@section('heading', $lead->brand_name ?: $lead->domain)

@section('content')
<div class="max-w-lg rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
    <div class="grid grid-cols-2 gap-3 text-sm">
        <div><p class="text-xs text-slate-500">Domain</p><p>{{ $lead->domain }}</p></div>
        <div><p class="text-xs text-slate-500">Score</p><p class="font-semibold">{{ $lead->audit_score }}</p></div>
        <div><p class="text-xs text-slate-500">Email</p><p>{{ $lead->email ?: '—' }}</p></div>
        <div><p class="text-xs text-slate-500">Phone</p><p>{{ $lead->phone ?: '—' }}</p></div>
        <div><p class="text-xs text-slate-500">Category</p><p>{{ $lead->category ?: '—' }}</p></div>
        <div><p class="text-xs text-slate-500">Created</p><p>{{ $lead->created_at->format('d M Y H:i') }}</p></div>
    </div>
    @if($lead->audit_payload)
        <div class="pt-3 border-t border-slate-100">
            <p class="text-xs text-slate-500 mb-2">Audit payload</p>
            <pre class="text-xs bg-slate-900 text-slate-100 p-3 rounded-lg overflow-x-auto">{{ json_encode($lead->audit_payload, JSON_PRETTY_PRINT) }}</pre>
        </div>
    @endif
</div>
@endsection
