<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): RedirectResponse
    {
        return redirect('../interbat/sso-login-web');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Ambil user sebelum logout
        $user = Auth::user();

        if ($user) {
            // Penanda sesi ini: jti (login SSO) atau session ID (login password)
            $mySessionIds = array_filter([
                $request->session()->get('device_session_id'),
                $request->session()->getId(),
            ]);

            // Kosongkan hanya kalau sesi aktif memang milik device ini
            if (in_array($user->current_session_id, $mySessionIds, true)) {
                $user->current_session_id = null;
                $user->current_session_device = null;
                $user->current_session_started_at = null;
                $user->save();
            }
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('../interbat/sso-login-web');
    }
}
