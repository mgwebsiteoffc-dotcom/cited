@extends('layouts.admin')
@section('title', 'Edit user')
@section('heading', 'Edit ' . $user->name)

@section('content')
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="max-w-lg rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
    @csrf @method('PUT')
    <div><label class="block text-sm text-slate-700 mb-1">Name</label><input name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">New password (optional)</label><input type="password" name="password" class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Role</label>
        <select name="role" class="w-full rounded-lg border-slate-300 py-2.5">
            @foreach(['owner','member','super_admin'] as $r)<option value="{{ $r }}" @selected($user->role===$r)>{{ $r }}</option>@endforeach
        </select></div>
    <div><label class="block text-sm text-slate-700 mb-1">Workspace</label>
        <select name="organization_id" class="w-full rounded-lg border-slate-300 py-2.5">
            <option value="">None</option>
            @foreach($orgs as $o)<option value="{{ $o->id }}" @selected($user->organization_id === $o->id)>{{ $o->name }}</option>@endforeach
        </select></div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($user->is_active) class="rounded border-slate-300"> Active</label>
    <button class="tap px-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Save</button>
</form>
@endsection
