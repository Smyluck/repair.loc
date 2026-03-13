<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (! auth()->check() || auth()->user()->role->value !== $role) {
            abort(Response::HTTP_FORBIDDEN, 'У вас нет прав доступа.');
        }

        return $next($request);
    }
}
