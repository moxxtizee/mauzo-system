<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Session::has('firebase_role') && Session::get('firebase_role') === 'admin') {
            return $next($request);
        }
        
        abort(403, 'Unauthorized access. Only admins can access this page.');
    }
}
