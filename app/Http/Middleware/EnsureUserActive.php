<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && ! Auth::user()->is_active) {
            $message = 'Akun ini sudah diblokir. Hubungi administrator.';

            if (Auth::user()->block_reason) {
                $message .= ' Alasan: '.Auth::user()->block_reason;
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors([
                'email' => $message,
            ]);
        }

        return $next($request);
    }
}
