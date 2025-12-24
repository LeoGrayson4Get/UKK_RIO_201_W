<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = Auth::guard('web')->user();

        $customer = Auth::guard('customer')->user();

        if ($customer && in_array('customer', $roles)) {
            return $next($request);
        }

        if ($user) {
            if (in_array('admin', $roles) && $user->role === 'Admin') {
                return $next($request);
            }
    
            if (in_array('owner', $roles) && $user->role === 'Owner') {
                return $next($request);
            }
        }

        return abort(403, 'You do not have permission to access this page.');
    }
}
