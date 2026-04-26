<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Session::has('firebase_role')) {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu.');
        }

        $userRole = Session::get('firebase_role');

        if (!in_array($userRole, $roles)) {
            abort(403, 'Huna ruhusa ya kufikia ukurasa huu.');
        }

        return $next($request);
    }
}
