<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Verifikasi "Saya bukan robot".
 *  - Jika RECAPTCHA_SITE_KEY & RECAPTCHA_SECRET_KEY diisi -> Google reCAPTCHA v2 (kotak centang).
 *  - Jika kosong -> kotak centang bawaan: token sesi + honeypot + minimal waktu isi form.
 */
class Captcha
{
    public static function usesGoogle(): bool
    {
        return filled(config('security.recaptcha.site_key'))
            && filled(config('security.recaptcha.secret'));
    }

    /** Dipanggil saat form ditampilkan. */
    public static function issue(Request $request): string
    {
        $token = Str::random(40);
        $request->session()->put('captcha_token', $token);
        $request->session()->put('captcha_issued_at', time());

        return $token;
    }

    /** Dipanggil saat form dikirim. */
    public static function passes(Request $request): bool
    {
        if (self::usesGoogle()) {
            $response = (string) $request->input('g-recaptcha-response');
            if ($response === '') {
                return false;
            }

            try {
                $result = Http::asForm()->timeout(8)->post(
                    'https://www.google.com/recaptcha/api/siteverify',
                    [
                        'secret' => config('security.recaptcha.secret'),
                        'response' => $response,
                        'remoteip' => $request->ip(),
                    ]
                );

                return (bool) $result->json('success');
            } catch (\Throwable $e) {
                report($e);

                return false;
            }
        }

        $expected = (string) $request->session()->pull('captcha_token', '');
        $issuedAt = (int) $request->session()->pull('captcha_issued_at', 0);

        return $request->boolean('not_robot')                       // kotak dicentang
            && $expected !== ''
            && hash_equals($expected, (string) $request->input('captcha_token'))
            && (time() - $issuedAt) >= 2                            // bot biasanya terlalu cepat
            && trim((string) $request->input('website')) === '';    // honeypot harus kosong
    }
}
