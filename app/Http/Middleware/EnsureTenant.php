<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Super admins live in /admin, not the tenant app.
        if ($user->isSuperAdmin() && ! $user->organization_id) {
            return redirect()->route('admin.dashboard');
        }

        $org = $user->organization;

        if (! $org) {
            abort(403, 'No workspace assigned to this account.');
        }

        // Roll the monthly usage window forward.
        if (! $org->usage_period_start || $org->usage_period_start->lt(now()->startOfMonth())) {
            $org->forceFill([
                'usage_period_start'     => now()->startOfMonth(),
                'runs_used_this_month'   => 0,
            ])->save();
        }

        app()->instance('tenant', $org);
        View::share('tenant', $org);

        return $next($request);
    }
}
