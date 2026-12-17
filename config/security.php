<?php

return [

    // Web otomatis kembali ke halaman login bila tidak ada aktivitas selama X menit
    'idle_timeout_minutes' => (int) env('IDLE_TIMEOUT_MINUTES', 1),

    // Salah password sebanyak ini -> kode OTP dikirim ke email
    'max_login_attempts' => (int) env('MAX_LOGIN_ATTEMPTS', 5),

    // Durasi pemblokiran setelah gagal login berulang (menit)
    'login_lockout_minutes' => (int) env('LOGIN_LOCKOUT_MINUTES', 30),

    // Pengaturan OTP
    'otp_ttl_minutes'    => (int) env('OTP_TTL_MINUTES', 5),
    'otp_max_tries'      => (int) env('OTP_MAX_TRIES', 5),
    'otp_resend_seconds' => (int) env('OTP_RESEND_SECONDS', 60),

    // Opsional: Google reCAPTCHA v2 ("I'm not a robot").
    // Jika dua key ini kosong, dipakai kotak centang bawaan aplikasi.
    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret'   => env('RECAPTCHA_SECRET_KEY'),
    ],
];
