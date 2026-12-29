<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyN8nKey
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, \Closure $next)
    {
        if (! hash_equals((string) config('services.n8n.secret'), (string) $request->header('X-Api-Key'))) {
            abort(401);
        }
        return $next($request);
    }
}
