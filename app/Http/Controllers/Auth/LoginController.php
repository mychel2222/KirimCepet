<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Display the main login page (supports Customer and Admin accounts).
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Display the dedicated administrator login page.
     */
    public function showAdminLoginForm(): View
    {
        return view('auth.admin-login');
    }

    /**
     * Authenticate an incoming login request and redirect by role.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        return $this->attemptLogin($request, requireAdmin: false);
    }

    /**
     * Authenticate an administrator login request from the admin portal.
     */
    public function adminLogin(LoginRequest $request): RedirectResponse
    {
        return $this->attemptLogin($request, requireAdmin: true);
    }

    /**
     * Log the authenticated user out and invalidate their session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah berhasil keluar dari akun.');
    }

    /**
     * Shared authentication flow with session regeneration and role-based redirection.
     */
    private function attemptLogin(LoginRequest $request, bool $requireAdmin): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();

        if ($requireAdmin && ! $user->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun ini tidak memiliki akses administrator. Silakan masuk melalui halaman login pelanggan.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute());
    }
}
