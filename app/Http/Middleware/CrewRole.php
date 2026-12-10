<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CrewRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::guard('crew')->user();
        if (!$user || !$user->hasRole($roles)) {
            if ($request->expectsJson() || $request->is('crew-site/api/*')) {
                return response()->json(['message' => 'Akses ditolak.'], 403);
            }
            abort(403, 'Akses tidak diizinkan untuk peran Anda.');
        }

        return $next($request);
    }
}
