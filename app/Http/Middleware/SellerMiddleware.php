<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SellerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $role = Session::get('firebase_role');
        if (Session::has('firebase_role') && ($role === 'seller' || $role === 'cashier' || $role === 'admin')) {
            return $next($request);
        }
        
        abort(403, 'Unauthorized access. You must be a seller/cashier to access this page.');
    }
}
