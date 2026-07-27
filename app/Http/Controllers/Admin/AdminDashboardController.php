<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Run;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'orgs'        => Organization::count(),
            'users'       => User::count(),
            'projects'    => Project::count(),
            'leads'       => Lead::count(),
            'runs_30d'    => Run::where('created_at', '>=', now()->subDays(30))->count(),
            'mrr'         => Organization::where('plan_status', 'active')
                                ->join('plans', 'plans.id', '=', 'organizations.plan_id')
                                ->sum(DB::raw("CASE WHEN organizations.billing_cycle='annual'
                                                    THEN plans.price_inr_annual/12
                                                    ELSE plans.price_inr END")),
            'revenue'     => Invoice::where('status', 'paid')->sum('total_inr'),
            'trialing'    => Organization::where('plan_status', 'trialing')->count(),
        ];

        // Infra cost tracking — margin visibility from day one.
        $cost30d = Run::where('created_at', '>=', now()->subDays(30))->sum('cost_usd');

        $planSplit = Organization::select('plans.name', DB::raw('count(*) as n'))
            ->leftJoin('plans', 'plans.id', '=', 'organizations.plan_id')
            ->groupBy('plans.name')->get();

        $recentOrgs = Organization::with('plan')->latest()->limit(8)->get();
        $recentLeads = Lead::latest()->limit(8)->get();

        $signupTrend = Organization::select(
                DB::raw('DATE(created_at) as d'), DB::raw('count(*) as n'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('d')->orderBy('d')->get();

        return view('admin.dashboard', compact(
            'stats', 'planSplit', 'recentOrgs', 'recentLeads', 'signupTrend', 'cost30d'
        ));
    }
}
