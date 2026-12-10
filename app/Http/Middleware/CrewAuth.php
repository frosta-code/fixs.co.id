<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CrewAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('crew')->check()) {
            if ($request->expectsJson() || $request->is('crew-site/api/*')) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('crew.login');
        }

        $user = Auth::guard('crew')->user();
        if (!$user->is_active) {
            Auth::guard('crew')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->is('crew-site/api/*')) {
                return response()->json(['message' => 'Akun dinonaktifkan.'], 403);
            }
            return redirect()->route('crew.login')->with('error', 'Akun Anda tidak aktif.');
        }

        return $next($request);
    }
}
