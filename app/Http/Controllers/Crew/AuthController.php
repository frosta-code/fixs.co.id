<?php

namespace App\Http\Controllers\Crew;

use App\Http\Controllers\Controller;
use App\Models\Crew\CrewAuditLog;
use App\Models\Crew\CrewUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('crew')->check()) {
            return redirect()->route('crew.home');
        }
        return view('crew.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'identity' => 'required|string|max:80',
            'password' => 'required|string',
        ]);

        $identity = trim($validated['identity']);
        $user = CrewUser::where('employee_number', $identity)
            ->orWhere('phone', $identity)
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('identity'))
                ->with('error', 'NIP / No. HP atau kata sandi tidak sesuai.');
        }

        if (!$user->is_active) {
            return back()
                ->withInput($request->only('identity'))
                ->with('error', 'Akun tidak aktif. Hubungi HR.');
        }

        Auth::guard('crew')->login($user, true);
        $request->session()->regenerate();

        CrewAuditLog::record($user->id, 'auth.login', 'CrewUser', $user->id);

        return match ($user->role) {
            'director' => redirect()->route('crew.director.index'),
            default => redirect()->route('crew.home'),
        };
    }

    public function logout(Request $request)
    {
        $user = Auth::guard('crew')->user();
        if ($user) {
            CrewAuditLog::record($user->id, 'auth.logout', 'CrewUser', $user->id);
        }

        Auth::guard('crew')->logout();
        $request->session()->forget(['crew_kiosk_unlocked_at', 'crew_kiosk_site_id']);
        $request->session()->regenerateToken();

        return redirect()->route('crew.login');
    }

    public function updateTheme(Request $request)
    {
        $validated = $request->validate([
            'theme_mode' => 'required|in:light,dark,system',
        ]);

        $user = Auth::guard('crew')->user();
        $user->update(['theme_mode' => $validated['theme_mode']]);

        return response()->json(['ok' => true, 'theme_mode' => $user->theme_mode]);
    }
}
