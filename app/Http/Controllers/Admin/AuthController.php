<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show the admin login screen.
     */
    public function showLoginForm(): View
    {
        return view('admin.login');
    }

    /**
     * Authenticate an administrator using username or email.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $identifier = trim((string) ($request->input('login') ?? $request->input('email')));
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $identifier,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            session()->flash('show_alya_opening', true);

            return redirect()
                ->intended(route('admin.portfolios.index'))
                ->with('success', 'Selamat datang kembali di Panel Admin '.config('atelier.brand_name').'.');
        }

        return back()
            ->withErrors(['login' => 'Username/email atau kata sandi yang Anda masukkan tidak sesuai.'])
            ->onlyInput('login');
    }

    /**
     * Log the administrator out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Anda telah keluar dari Panel Admin.');
    }
}
