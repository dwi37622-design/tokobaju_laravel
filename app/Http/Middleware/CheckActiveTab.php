<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveTab
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        $key = 'active_tab:' . $user->id . ':' .
            hash('sha256', $request->session()->getId());

        $activeTab = Cache::get($key);

        if ($activeTab === null) {
            return $next($request);
        }

        $tabId = $request->header('X-Tab-ID')
            ?: $request->input('tab_id')
            ?: $request->query('tab_id');

        if (!$tabId) {
            if ($request->isMethod('GET') && !$request->expectsJson()) {
                return $next($request);
            }

            return response()->json([
                'message' => 'Identitas tab tidak ditemukan. Silakan buka ulang halaman.'
            ], 409);
        }

        if (!hash_equals((string) $activeTab, (string) $tabId)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda telah dibuka di tab lain. Silakan lanjutkan aktivitas pada tab terbaru.'
                ], 409);
            }

            return response(
                'Akun Anda telah dibuka di tab lain. Silakan lanjutkan aktivitas pada tab terbaru.',
                409
            );
        }

        return $next($request);
    }
}
