<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use App\Support\CurrentOrganization;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCurrentOrganization
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null) {
            $organization = Organization::query()->find($user->organization_id);

            if ($organization === null) {
                abort(403, 'This account is not associated with an organization.');
            }

            app(CurrentOrganization::class)->set($organization);
        }

        return $next($request);
    }
}
