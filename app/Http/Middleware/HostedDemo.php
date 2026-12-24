<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HostedDemo
{
    public function handle(Request $request, Closure $next)
    {
        if (! config('demo.hosted')) {
            return $next($request);
        }

        abort_unless(config('mail.default') === 'array' && ! config('app.debug'), 503);
        abort_if($request->is('register', 'forgot-password', 'reset-password*', 'staff-invitations/*', 'employes/*/invite'), 404);
        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Cache-Control', 'private, no-store');

        return $response;
    }
}
