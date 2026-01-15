<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Tenant;
use Illuminate\Http\Request;
use App\Services\TenantDatabaseService;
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
        $subdomain = $request->getHost();
        // dd($subdomain);
        if($subdomain && $subdomain !== 'localhost')
        {
            $tenant = Tenant::where('subdomain', $subdomain)->first();
            // dd($tenant);
            if($tenant && config('database.connections.tenant.database') !== $tenant->database) {
                // connect to tenant database
                (new TenantDatabaseService())->connectToDB($tenant);
                // migrate tenant database
                (new TenantDatabaseService())->migrateTenantDB($tenant);

            } else {
                abort(404, 'Tenant not found');
            }
        }
        return $next($request);
    }
}
