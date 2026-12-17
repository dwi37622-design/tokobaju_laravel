<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class LoginHistory extends Model
{
    public const STATUS_LABELS = [
        'success' => 'Login berhasil',
        'failed' => 'Password salah',
        'otp_sent' => 'OTP dikirim',
        'otp_success' => 'Login via OTP',
        'otp_failed' => 'OTP salah/kedaluwarsa',
        'captcha_failed' => 'Captcha gagal',
        'logout' => 'Logout',
        'timeout' => 'Logout otomatis (idle)',
    ];

    protected $fillable = [
        'user_id', 'email', 'role', 'status', 'keterangan', 'ip_address', 'user_agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Catat satu kejadian login. */
    public static function record(Request $request, string $status, ?string $email = null, ?User $user = null, ?string $note = null): self
    {
        return self::create([
            'user_id' => $user?->id,
            'email' => $email ?? $user?->email,
            'role' => $user?->role,
            'status' => $status,
            'keterangan' => $note,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]);
    }
}
