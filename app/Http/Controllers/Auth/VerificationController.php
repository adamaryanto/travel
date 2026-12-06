<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VerificationController extends Controller
{
    public function show(Request $request)
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('register');
        }

        return view('admin.auth.verify', [
            'email' => $user->email,
            'otpSeconds' => $this->remainingSeconds($user->email_otp_expires_at),
            'lockSeconds' => $this->remainingSeconds($user->otp_locked_until),
        ]);
    }

    public function reset(Request $request)
    {
        $user = $this->pendingUser($request);

        if ($user) {
            $user->delete();
        }

        $request->session()->forget('pending_verification_user_id');

        return redirect()->route('register')->with('success', 'Silakan daftar ulang.');
    }

    public function verify(Request $request)
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('register');
        }

        if ($this->remainingSeconds($user->otp_locked_until) > 0) {
            return back()->withErrors([
                'otp' => 'Terlalu banyak permintaan OTP. Coba lagi setelah batas waktu selesai.',
            ])->withInput();
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        if (! $user->email_otp || ! Hash::check($validated['otp'], $user->email_otp)) {
            return back()->withErrors(['otp' => 'Kode OTP salah.'])->withInput();
        }

        if (! $user->email_otp_expires_at || $user->email_otp_expires_at->isPast()) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang.'])->withInput();
        }

        $user->update([
            'email_verified_at' => now(),
            'email_otp' => null,
            'email_otp_expires_at' => null,
            'otp_requests' => 0,
            'otp_locked_until' => null,
        ]);

        $request->session()->forget('pending_verification_user_id');
        Auth::login($user, true);

        return redirect()->route('home')->with('success', 'Email berhasil diverifikasi. Selamat datang!');
    }

    public function resend(Request $request)
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('register');
        }

        $lockLeft = $this->remainingSeconds($user->otp_locked_until);

        if ($lockLeft > 0) {
            return back()->withErrors([
                'otp' => 'Terlalu banyak permintaan OTP. Coba lagi dalam '.ceil($lockLeft / 60).' menit.',
            ]);
        }

        if ($user->otp_requests >= 3) {
            $user->update(['otp_locked_until' => now()->addMinutes(30)]);

            return back()->withErrors([
                'otp' => 'Batas 3 permintaan OTP tercapai. Akun ini dibekukan selama 30 menit.',
            ]);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'email_otp' => Hash::make($otp),
            'email_otp_expires_at' => now()->addMinutes(2),
            'otp_requests' => $user->otp_requests + 1,
        ]);

        try {
            Mail::to($user->email)->send(new VerifyEmailOtp($user, $otp));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim ulang OTP verifikasi: '.$e->getMessage());
        }

        $request->session()->forget('errors');

        return back()->with('success', 'Kode OTP baru sudah dikirim ke email Anda.');
    }

    protected function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('pending_verification_user_id');

        if (! $id) {
            return null;
        }

        $user = User::find($id);

        if (! $user || $user->email_verified_at) {
            return null;
        }

        return $user;
    }

    protected function remainingSeconds($timestamp): int
    {
        if (! $timestamp) {
            return 0;
        }

        return max(0, (int) now()->diffInSeconds($timestamp, false));
    }
}
