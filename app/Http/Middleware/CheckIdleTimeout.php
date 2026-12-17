<?php

namespace App\Http\Middleware;

use App\Models\LoginHistory;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckIdleTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Batas waktu tidak aktif: 5 menit
            $minutes = (int) config('security.idle_timeout_minutes', 5);

            $lastActivity = (int) $request->session()->get(
                'last_activity',
                time()
            );

            // Periksa apakah pengguna tidak aktif selama 5 menit
            if (time() - $lastActivity >= $minutes * 60) {
                $user = Auth::user();

                LoginHistory::record(
                    $request,
                    'timeout',
                    $user->email,
                    $user,
                    "Logout otomatis karena tidak aktif selama {$minutes} menit"
                );

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi berakhir. Silakan login kembali.'
                    ], 401);
                }

                return redirect()->route('login')->with(
                    'warning',
                    "Sesi berakhir karena tidak ada aktivitas selama {$minutes} menit. Silakan login kembali."
                );
            }

            // Simpan waktu aktivitas terakhir
            $request->session()->put('last_activity', time());
        }

        return $next($request);
    }
}
