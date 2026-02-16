<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (! in_array(auth()->user()->role, $roles)) {

            // Untuk request Inertia / web biasa
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Redirect aman ke dashboard
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki akses');
        }

        return $next($request);
    }
}


