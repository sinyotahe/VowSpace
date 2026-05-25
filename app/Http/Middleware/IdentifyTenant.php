<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $domain = config('app.domain');

        if ($domain && str_contains($host, $domain)) {
            $parts = explode('.', $host);
            $subdomain = $parts[0] ?? null;

            if ($subdomain && $subdomain !== 'www') {
                $tenant = User::where('subdomain', $subdomain)->first();

                if (! $tenant) {
                    abort(404, 'Tenant not found.');
                }

                app()->instance('tenant.id', $tenant->id);
                app()->instance('tenant', $tenant);
                $request->merge(['tenant_subdomain' => $subdomain]);
            }
        }

        return $next($request);
    }
}
