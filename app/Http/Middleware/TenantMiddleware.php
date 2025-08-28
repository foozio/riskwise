<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $domain = $request->getHost();
        
        // Skip tenant resolution for central domain
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        if ($domain === $appHost) {
            return $next($request);
        }
        
        $tenant = Tenant::where('domain', $domain)->first();
        
        if (!$tenant || !$tenant->active) {
            abort(404);
        }
        
        // Set the tenant for the current request
        app()->instance('tenant', $tenant);
        
        return $next($request);
    }
}