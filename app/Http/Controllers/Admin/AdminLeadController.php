<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class AdminLeadController extends Controller
{
    public function index(Request $request)
    {
        $leads = Lead::when($request->get('status'), fn ($b, $s) => $b->where('status', $s))
            ->when($request->get('q'), fn ($b, $q) => $b->where(fn ($w) => $w
                ->where('domain', 'like', "%$q%")->orWhere('email', 'like', "%$q%")))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.leads.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        return view('admin.leads.show', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $lead->update($request->validate([
            'status' => ['required', 'in:new,contacted,converted,lost'],
        ]));

        return back()->with('success', 'Lead updated.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return back()->with('success', 'Lead deleted.');
    }

    public function export()
    {
        $leads = Lead::latest()->get();

        $csv = "Domain,Brand,Email,Phone,Category,Score,Status,Created\n";

        foreach ($leads as $l) {
            $csv .= implode(',', [
                $l->domain, '"'.$l->brand_name.'"', $l->email, $l->phone,
                '"'.$l->category.'"', $l->audit_score, $l->status,
                $l->created_at->toDateString(),
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="leads-'.now()->toDateString().'.csv"',
        ]);
    }
}
