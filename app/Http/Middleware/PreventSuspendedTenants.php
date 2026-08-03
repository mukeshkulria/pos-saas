<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventSuspendedTenants
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (tenant() && tenant('status') === 'suspended') {
            abort(403, 'Your tenant account has been suspended. Please contact head office.');
        }

        return $next($request);
    }
}
