<?php

namespace App\Http\Controllers;

use App\Models\LoginAlertToken;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoginAlertController extends Controller
{
    /**
     * Menampilkan halaman konfirmasi dari tautan email.
     */
    public function show(Request $request, string $token): View
    {
        $action = $request->query('action');

        abort_unless(
            in_array($action, ['confirm', 'reject'], true),
            404
        );

        $record = $this->findValidToken($token);

        abort_if(
            !$record,
            410,
            'Tautan konfirmasi sudah kedaluwarsa atau tidak valid.'
        );

        return view('auth.login-alert', [
            'token' => $token,
            'action' => $action,
            'user' => $record->user,
        ]);
    }

    /**
     * Konfirmasi bahwa login benar dilakukan oleh pemilik akun.
     */
    public function confirm(
        Request $request,
        string $token
    ): RedirectResponse {
        $confirmed = DB::transaction(function () use ($token) {
            $record = LoginAlertToken::where(
                'token_hash',
                hash('sha256', $token)
            )->lockForUpdate()->first();

            if (
                !$record ||
                $record->expires_at->isPast() ||
                $record->confirmed_at ||
                $record->rejected_at
            ) {
                return false;
            }

            $record->forceFill([
                'confirmed_at' => now(),
            ])->save();

            return true;
        });

        if (!$confirmed) {
            return redirect()->route('login')
                ->with(
                    'error',
                    'Tautan tidak valid, kedaluwarsa, atau sudah digunakan.'
                );
        }

        return redirect()->route('login')
            ->with(
                'success',
                'Login berhasil dikonfirmasi sebagai aktivitas Anda.'
            );
    }

    /**
     * Laporkan login yang bukan dilakukan oleh pemilik akun.
     * Semua sesi aktif akun akan diakhiri.
     */
    public function reject(
        Request $request,
        string $token
    ): RedirectResponse {
        $userId = DB::transaction(function () use ($token) {
            $record = LoginAlertToken::where(
                'token_hash',
                hash('sha256', $token)
            )->lockForUpdate()->first();

            if (
                !$record ||
                $record->expires_at->isPast() ||
                $record->confirmed_at ||
                $record->rejected_at
            ) {
                return null;
            }

            $userId = $record->user_id;

            // Tandai token sebagai laporan yang sudah digunakan.
            $record->forceFill([
                'rejected_at' => now(),
            ])->save();

            // Hapus seluruh sesi aktif milik akun tersebut.
            DB::table('sessions')
                ->where('user_id', $userId)
                ->delete();

            return $userId;
        });

        if (!$userId) {
            return redirect()->route('login')
                ->with(
                    'error',
                    'Tautan tidak valid, kedaluwarsa, atau sudah digunakan.'
                );
        }

        // Jika laporan dilakukan dari sesi akun yang sama,
        // keluarkan juga pengguna dari browser tersebut.
        if (
            Auth::check() &&
            (int) Auth::id() === (int) $userId
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login')
            ->with(
                'success',
                'Laporan diterima. Semua sesi login akun telah diakhiri. Segera ganti password Anda.'
            );
    }

    /**
     * Mencari token yang masih berlaku dan belum digunakan.
     */
    private function findValidToken(
        string $token
    ): ?LoginAlertToken {
        return LoginAlertToken::with('user')
            ->where(
                'token_hash',
                hash('sha256', $token)
            )
            ->where('expires_at', '>', now())
            ->whereNull('confirmed_at')
            ->whereNull('rejected_at')
            ->first();
    }
}
