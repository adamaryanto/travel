<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (! Auth::user()->is_active) {
                $blockedUser = Auth::user();
                Auth::logout();

                $message = 'Akun ini sudah diblokir. Hubungi administrator.';

                if ($blockedUser->block_reason) {
                    $message .= ' Alasan: '.$blockedUser->block_reason;
                }

                return back()->withErrors([
                    'email' => $message,
                ])->onlyInput('email');
            }

            if (! Auth::user()->isAdmin() && ! Auth::user()->email_verified_at) {
                $unverifiedUser = Auth::user();
                Auth::logout();
                $request->session()->put('pending_verification_user_id', $unverifiedUser->id);

                return redirect()->route('verification.notice')
                    ->with('error', 'Email belum diverifikasi. Masukkan kode OTP yang sudah dikirim.');
            }

            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended('/admin');
            }

            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
