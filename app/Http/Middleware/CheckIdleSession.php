<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckIdleSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            $lastActivity = (int) $request->session()->get(
                'last_activity',
                time()
            );

            // Batas tidak aktif 5 menit
            $timeout = 5 * 60;

            if (time() - $lastActivity >= $timeout) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi berakhir karena tidak ada aktivitas selama 5 menit.'
                    ], 401);
                }

                return redirect()->route('login')
                    ->with(
                        'warning',
                        'Anda otomatis logout karena tidak aktif selama 5 menit. Silakan login kembali.'
                    );
            }

            // Perbarui waktu aktivitas
            $request->session()->put('last_activity', time());
        }

        return $next($request);
    }
}
