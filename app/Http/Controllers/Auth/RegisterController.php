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
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect(Auth::user()->isAdmin() ? '/admin' : '/');
        }

        return view('admin.auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->where(fn ($query) => $query->whereNotNull('email_verified_at'))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => 'user',
            'provider' => 'manual',
            'password' => Hash::make($validated['password']),
            'email_verified_at' => null,
            'email_otp' => Hash::make($otp),
            'email_otp_expires_at' => now()->addMinutes(2),
            'otp_requests' => 1,
            'otp_locked_until' => null,
        ];

        $user = User::where('email', $validated['email'])
            ->whereNull('email_verified_at')
            ->first();

        if ($user) {
            $user->update($data);
        } else {
            $user = User::create($data);
        }

        try {
            Mail::to($user->email)->send(new VerifyEmailOtp($user, $otp));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim OTP verifikasi: '.$e->getMessage());
        }

        $request->session()->put('pending_verification_user_id', $user->id);

        return redirect()->route('verification.notice')
            ->with('success', 'Kode OTP sudah dikirim ke email Anda.');
    }
}
