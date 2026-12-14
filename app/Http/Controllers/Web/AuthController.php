<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Support\Menus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the login form, unless the visitor is already signed in.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->user() !== null) {
            return redirect()->route('app.home');
        }

        return view('auth.login');
    }

    /**
     * Authenticate with the session guard and redirect to the role landing page.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()
            ->route(Menus::homeRoute($request->user()))
            ->with('status_title', 'Login berhasil')
            ->with('status', 'Selamat datang, '.$request->user()->name.'.');
    }

    /**
     * Show the public reporter registration form.
     */
    public function showRegister(Request $request): View|RedirectResponse
    {
        if ($request->user() !== null) {
            return redirect()->route('app.home');
        }

        return view('auth.register');
    }

    /**
     * Register a public reporter and sign them in immediately.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::Pelapor,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route(Menus::homeRoute($user))
            ->with('status_title', 'Pendaftaran berhasil')
            ->with('status', 'Akun pelapor berhasil dibuat. Selamat datang, '.$user->name.'.');
    }

    /**
     * End the session and return to the login screen.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status_title', 'Logout berhasil')
            ->with('status', 'Sesi Anda telah diakhiri dengan aman.');
    }
}
