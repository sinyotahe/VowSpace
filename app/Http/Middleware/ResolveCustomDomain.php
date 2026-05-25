<?php

namespace App\Http\Middleware;

use App\Models\Invitation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCustomDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $domain = config('app.domain');

        if ($domain && $host === $domain) {
            return $next($request);
        }

        if ($domain && ! str_contains($host, $domain)) {
            $invitation = Invitation::where('custom_domain', $host)
                ->whereNotNull('domain_verified_at')
                ->first();

            if ($invitation) {
                $request->merge(['resolved_invitation' => $invitation]);
                app()->instance('custom-domain-invitation', $invitation);

                return $next($request);
            }
        }

        return $next($request);
    }
}
