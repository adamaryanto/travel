<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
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

            $user = User::where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?: explode('@', $email)[0],
                    'email' => $email,
                    'role' => 'user',
                    'provider' => 'google',
                    'password' => Hash::make(Str::random(32)),
                    'email_verified_at' => now(),
                ]);
            } elseif (! $user->email_verified_at) {
                $user->email_verified_at = now();
                $user->save();
            }

            if (! $user->is_active) {
                $message = 'Akun ini sudah diblokir. Hubungi administrator.';

                if ($user->block_reason) {
                    $message .= ' Alasan: '.$user->block_reason;
                }

                return redirect()->route('admin.login')->withErrors([
                    'email' => $message,
                ]);
            }

            Auth::login($user, true);

            if ($user->isAdmin()) {
                return redirect()->intended('/admin');
            }

            return redirect()->route('home');
        } catch (\Exception $e) {
            Log::error('Google OAuth callback error: '.$e->getMessage());

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Gagal login dengan Google. Silakan coba lagi.',
            ]);
        }
    }
}
