@extends('layouts.app')
@section('title', 'Get started')
@section('heading', 'Welcome')

@section('content')
<div class="max-w-lg mx-auto text-center py-8">
    <div class="h-14 w-14 rounded-2xl grid place-items-center mx-auto text-white" style="background: var(--brand)">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 4v16m8-8H4"/></svg>
    </div>
    <h2 class="text-lg font-semibold text-slate-900 mt-4">Add your first brand</h2>
    <p class="text-sm text-slate-500 mt-2">
        We'll generate a starter prompt set for your category, run it across ChatGPT, Perplexity,
        Gemini and Google AI Overviews, and show you exactly which sources the engines read.
    </p>
    <a href="{{ route('projects.create') }}" class="tap inline-flex items-center px-5 mt-5 rounded-lg text-white text-sm font-medium" style="background: var(--brand)">
        Add a brand
    </a>
</div>
@endsection
