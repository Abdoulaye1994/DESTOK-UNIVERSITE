<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDashboardAccess
{
    /**
     * Allow only admin and chef roles to access the UP-ROOMS control dashboard.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canAccessDashboard()) {
            abort(403, 'Accès réservé aux administrateurs et chefs de service UP-ROOMS.');
        }

        return $next($request);
    }
}
