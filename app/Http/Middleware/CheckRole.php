<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{

    public function handle(Request $request, Closure $next, string $role): Response
    {
        // İstifadəçi giriş etməyibsə və ya rolu tələb olunanla uyğun gəlmirsə: 403 Forbidden
        if (!auth()->check() || auth()->user()->role !== $role) {
            abort(403, 'Bu səhifəyə daxil olmaq üçün icazəniz yoxdur.');
        }

        return $next($request);
    }
}
