@extends('layouts.admin')
@section('title', 'Add user')
@section('heading', 'Add user')

@section('content')
<form method="POST" action="{{ route('admin.users.store') }}" class="max-w-lg rounded-2xl bg-white border border-slate-200 p-4 space-y-3">
    @csrf
    <div><label class="block text-sm text-slate-700 mb-1">Name</label><input name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Phone</label><input name="phone" value="{{ old('phone') }}" class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Password</label><input type="password" name="password" required class="w-full rounded-lg border-slate-300 py-2.5"></div>
    <div><label class="block text-sm text-slate-700 mb-1">Role</label>
        <select name="role" class="w-full rounded-lg border-slate-300 py-2.5">
            <option value="owner">Owner</option><option value="member">Member</option><option value="super_admin">Super admin</option>
        </select></div>
    <div><label class="block text-sm text-slate-700 mb-1">Workspace</label>
        <select name="organization_id" class="w-full rounded-lg border-slate-300 py-2.5">
            <option value="">None (super admin)</option>
            @foreach($orgs as $o)<option value="{{ $o->id }}">{{ $o->name }}</option>@endforeach
        </select></div>
    <button class="tap px-5 rounded-lg bg-brand-600 text-white text-sm font-medium">Create user</button>
</form>
@endsection
