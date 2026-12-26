<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Preserve the existing login template and pass its token into Laravel's CSRF validator. */
final class LegacyLoginToken
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('POST') && $request->is('login') && !$request->has('_token')) {
            $request->merge(['_token' => $request->input('csrf_token')]);
        }
        return $next($request);
    }
}
