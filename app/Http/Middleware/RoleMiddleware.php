<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless(auth()->check(), 401);
        
        $userRole = auth()->user()->role;
        $roleValue = $userRole instanceof \App\Enums\UserRole ? $userRole->value : $userRole;

        abort_unless(in_array($roleValue, $roles), 403, 'Unauthorized.');
        
        return $next($request);
    }
}
