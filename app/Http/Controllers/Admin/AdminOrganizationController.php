<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Plan;
use Illuminate\Http\Request;

class AdminOrganizationController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $orgs = Organization::with('plan')
            ->withCount(['users', 'projects'])
            ->when($q, fn ($b) => $b->where('name', 'like', "%$q%"))
            ->when($request->get('status'), fn ($b, $s) => $b->where('plan_status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.organizations.index', compact('orgs', 'q'));
    }

    public function show(Organization $organization)
    {
        $organization->load('plan', 'users', 'projects', 'invoices');

        return view('admin.organizations.show', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $data = $request->validate([
            'plan_id'         => ['nullable', 'exists:plans,id'],
            'plan_status'     => ['required', 'in:trialing,active,past_due,cancelled'],
            'plan_expires_at' => ['nullable', 'date'],
            'runs_used_this_month' => ['nullable', 'integer', 'min:0'],
        ]);

        $organization->update($data);

        return back()->with('success', 'Workspace updated.');
    }

    public function destroy(Organization $organization)
    {
        $organization->delete();

        return redirect()->route('admin.organizations.index')->with('success', 'Workspace deleted.');
    }
}
