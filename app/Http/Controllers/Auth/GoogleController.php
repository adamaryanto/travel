<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email = $googleUser->getEmail();

            if (! $email) {
                return redirect()->route('admin.login')->withErrors([
                    'email' => 'Email tidak ditemukan dari akun Google Anda.',
                ]);
            }

            // Berbeda dengan RentCar (pengunjung boleh daftar sendiri):
            // di ValteraTravel hanya email yang SUDAH terdaftar sebagai
            // akun admin yang boleh masuk lewat Google. Email lain ditolak,
            // supaya sembarang akun Google tidak bisa jadi admin.
            $user = User::where('email', $email)->first();

            if (! $user) {
                return redirect()->route('admin.login')->withErrors([
                    'email' => 'Akun Google ini belum terdaftar sebagai admin. Hubungi admin ValteraTravel.',
                ]);
            }

            if (! $user->email_verified_at) {
                $user->email_verified_at = now();
                $user->save();
            }

            Auth::login($user, true);

            return redirect()->intended('/admin');
        } catch (\Exception $e) {
            Log::error('Google OAuth callback error: '.$e->getMessage());

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Gagal login dengan Google. Silakan coba lagi.',
            ]);
        }
    }
}
