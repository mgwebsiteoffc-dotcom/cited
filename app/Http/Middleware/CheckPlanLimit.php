<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        $org = $request->user()?->organization;

        if ($org && ! $org->isActive()) {
            return redirect()->route('billing.index')
                ->with('error', 'Your plan has expired. Please renew to continue tracking.');
        }

        return $next($request);
    }
}
