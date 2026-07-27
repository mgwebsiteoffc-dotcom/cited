<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $users = User::with('organization.plan')
            ->when($q, fn ($b) => $b->where(fn ($w) => $w
                ->where('name', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%")))
            ->when($request->get('role'), fn ($b, $r) => $b->where('role', $r))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function create()
    {
        $orgs = Organization::orderBy('name')->get();

        return view('admin.users.create', compact('orgs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:120'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'password'        => ['required', Password::min(8)],
            'role'            => ['required', 'in:super_admin,owner,member'],
            'organization_id' => ['nullable', 'exists:organizations,id'],
        ]);

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        $orgs = Organization::orderBy('name')->get();

        return view('admin.users.edit', compact('user', 'orgs'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:120'],
            'email'           => ['required', 'email', 'unique:users,email,'.$user->id],
            'phone'           => ['nullable', 'string', 'max:20'],
            'role'            => ['required', 'in:super_admin,owner,member'],
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'is_active'       => ['nullable', 'boolean'],
            'password'        => ['nullable', Password::min(8)],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function toggle(User $user)
    {
        abort_if($user->id === auth()->id(), 403);

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'User status changed.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot delete yourself.');

        $user->delete();

        return back()->with('success', 'User deleted.');
    }

    /** Log in as a tenant user to reproduce support issues. */
    public function impersonate(Request $request, User $user)
    {
        abort_if($user->isSuperAdmin(), 403);

        $request->session()->put('impersonator_id', auth()->id());
        auth()->login($user);

        return redirect()->route('dashboard')->with('success', "Now viewing as {$user->name}.");
    }

    public function stopImpersonating(Request $request)
    {
        $id = $request->session()->pull('impersonator_id');

        abort_unless($id, 403);

        auth()->loginUsingId($id);

        return redirect()->route('admin.users.index')->with('success', 'Impersonation ended.');
    }
}
