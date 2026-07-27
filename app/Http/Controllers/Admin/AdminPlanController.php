<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPlanController extends Controller
{
    public function index()
    {
        $plans = Plan::withCount('organizations')->orderBy('sort_order')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['name']);

        Plan::create($data);

        return redirect()->route('admin.plans.index')->with('success', 'Plan created.');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $plan->update($this->validated($request, $plan));

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated.');
    }

    public function destroy(Plan $plan)
    {
        if ($plan->organizations()->exists()) {
            return back()->with('error', 'Cannot delete a plan that has active subscribers.');
        }

        $plan->delete();

        return back()->with('success', 'Plan deleted.');
    }

    protected function validated(Request $request, ?Plan $plan = null): array
    {
        $data = $request->validate([
            'name'             => ['required', 'string', 'max:80'],
            'description'      => ['nullable', 'string'],
            'price_inr'        => ['required', 'integer', 'min:0'],
            'price_inr_annual' => ['required', 'integer', 'min:0'],
            'max_projects'     => ['required', 'integer', 'min:1'],
            'max_prompts'      => ['required', 'integer', 'min:1'],
            'max_competitors'  => ['required', 'integer', 'min:0'],
            'max_engines'      => ['required', 'integer', 'min:1', 'max:4'],
            'runs_per_month'   => ['required', 'integer', 'min:1'],
            'cadence'          => ['required', 'in:weekly,twice_weekly,daily'],
            'sort_order'       => ['nullable', 'integer'],
        ]);

        foreach (['white_label', 'action_center', 'api_access', 'is_agency', 'is_active', 'is_featured'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
