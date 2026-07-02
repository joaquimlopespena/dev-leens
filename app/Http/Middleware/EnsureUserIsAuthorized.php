<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAuthorized
{
    /**
     * Handle an incoming request.
     *
     * Check if the authenticated user is authorized to access the system.
     * Redirect unauthorized users to the waiting authorization notice page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && ! auth()->user()->is_authorized) {
            return redirect()->route('waiting-authorization');
        }

        return $next($request);
    }
}
