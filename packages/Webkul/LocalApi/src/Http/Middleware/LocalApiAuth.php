<?php

namespace Webkul\LocalApi\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Bearer token check for every /api/local route. Constant-time compare so
 * token bytes can't be timing-leaked. Fail closed: an unset/weak token
 * authorizes nothing.
 */
class LocalApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        $expected = env('LOCAL_API_TOKEN');

        if (! $expected || strlen($expected) < 32) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        if (! hash_equals($expected, (string) $request->bearerToken())) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        return $next($request);
    }
}
