<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                
                // ========================================================
                // TAMBAHAN BARU: Cek jika pengguna belum verifikasi OTP
                // ========================================================
                if (Auth::user()->email_verified_at === null) {
                    // Paksa Logout agar sesi terhapus
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    
                    // Biarkan mereka masuk ke halaman Login / Register dengan bersih
                    return $next($request);
                }

                // ========================================================
                // LOGIKA REDIRECT CERDAS (CEK ROLE ADMIN / IKM)
                // ========================================================
                if (Auth::user()->role == 'admin') {
                    return redirect()->route('admin.dashboard');
                }
                
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}