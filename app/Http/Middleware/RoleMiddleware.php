<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Route::middleware(['auth', 'role:admin'])->group(function () {});

        Route::middleware(['auth', 'role:pelanggan'])->group(function () {});
       
        return $next($request);
    }
    
}
