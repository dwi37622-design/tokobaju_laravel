<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Mail\LoginAlertMail;
use App\Models\LoginHistory;
use App\Models\LoginAlertToken;
use App\Models\User;
use App\Support\Captcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    private const DUMMY_HASH = '$2y$12$CP/I6KhknV/tNVf9qN1jGeisvT935QSefUI3/mVchHCgbL87CSIzS';

    // =========================
    // LOGIN
    // =========================

    public function showLogin(Request $request)
    {
        return view('auth.login', [
            'captchaToken' => Captcha::issue($request),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255',
        ]);

        $email = Str::lower(trim($request->input('email')));

        $max = (int) config('security.max_login_attempts', 5);
        $lockoutMinutes = (int) config('security.login_lockout_minutes', 30);

        if (Cache::has($this->lockoutKey($email))) {
            return back()->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan login. Silakan tunggu {$lockoutMinutes} menit."
                ]);
        }

        if (!Captcha::passes($request)) {
            LoginHistory::record(
                $request,
                'captcha_failed',
                $email,
                null,
                'Verifikasi CAPTCHA gagal'
            );

            return back()->withInput($request->only('email'))
                ->withErrors([
                    'captcha' => 'Verifikasi Saya bukan robot gagal. Silakan coba lagi.'
                ]);
        }

        $attemptsNow = (int) Cache::get($this->attemptKey($email), 0);

        if ($attemptsNow >= $max) {
            Cache::put(
                $this->lockoutKey($email),
                true,
                now()->addMinutes($lockoutMinutes)
            );

            return back()->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Terlalu banyak percobaan login. Silakan tunggu {$lockoutMinutes} menit."
                ]);
        }

        $user = User::where('email', $email)->first();

        $passwordOk = $user
            ? Hash::check($request->input('password'), $user->password)
            : Hash::check($request->input('password'), self::DUMMY_HASH) && false;

        if ($user && $passwordOk) {
            Cache::forget($this->attemptKey($email));
            Cache::forget($this->lockoutKey($email));
            Cache::forget($this->otpKey($email));

            $sent = $this->sendOtp($request, $user);

            if (!$sent) {
                Cache::forget($this->otpKey($email));

                return back()->withInput($request->only('email'))
                    ->withErrors([
                        'email' => 'OTP gagal dikirim. Periksa konfigurasi Gmail pada file .env.'
                    ]);
            }

            $request->session()->put('otp_email', $email);

            $request->session()->put(
                'otp_expires_at',
                time() + ((int) config('security.otp_ttl_minutes', 5) * 60)
            );

            $request->session()->put('otp_last_sent', time());

            return redirect()->route('otp.show')
                ->with('success', 'Kode OTP berhasil dikirim ke email kamu.');
        }

        $attempts = $this->hitAttempts($email);

        LoginHistory::record(
            $request,
            'failed',
            $email,
            $user,
            "Password salah (percobaan {$attempts}/{$max})"
        );

        if ($attempts >= $max) {
            return back()->withInput($request->only('email'))
                ->withErrors([
                    'email' => "Percobaan login sudah mencapai batas. Silakan tunggu {$lockoutMinutes} menit."
                ]);
        }

        return back()->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Email atau password salah.'
            ]);
    }

    // =========================
    // VERIFIKASI OTP
    // =========================

    public function showOtp(Request $request)
    {
        if (!$request->session()->has('otp_email')) {
            return redirect()->route('login');
        }

        $remaining = max(
            0,
            (int) $request->session()->get('otp_expires_at', 0) - time()
        );

        $resendIn = max(
            0,
            (int) $request->session()->get('otp_last_sent', 0)
            + (int) config('security.otp_resend_seconds', 60)
            - time()
        );

        return view('auth.otp', [
            'email' => $request->session()->get('otp_email'),
            'remaining' => $remaining,
            'resendIn' => $resendIn,
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $email = $request->session()->get('otp_email');

        if (!$email) {
            return redirect()->route('login');
        }

        if (time() > (int) $request->session()->get('otp_expires_at', 0)) {
            Cache::forget($this->otpKey($email));

            $request->session()->forget([
                'otp_email',
                'otp_expires_at',
                'otp_last_sent'
            ]);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Kode OTP sudah kedaluwarsa. Silakan login kembali.'
                ]);
        }

        $key = $this->otpKey($email);
        $record = Cache::get($key);
        $user = User::where('email', $email)->first();

        if (!$record || $record['expires_at'] < time()) {
            Cache::forget($key);

            LoginHistory::record(
                $request,
                'otp_failed',
                $email,
                $user,
                'OTP kedaluwarsa atau tidak ditemukan'
            );

            return back()->withErrors([
                'otp' => 'Kode OTP salah atau sudah kedaluwarsa.'
            ]);
        }

        if ($record['tries'] >= (int) config('security.otp_max_tries', 5)) {
            Cache::forget($key);

            LoginHistory::record(
                $request,
                'otp_failed',
                $email,
                $user,
                'OTP diblokir karena terlalu banyak percobaan'
            );

            return back()->withErrors([
                'otp' => 'Terlalu banyak percobaan. Silakan kirim ulang OTP.'
            ]);
        }

        if (!hash_equals(
            $record['hash'],
            $this->hashOtp($request->input('otp'))
        )) {
            $record['tries']++;

            Cache::put(
                $key,
                $record,
                Carbon::createFromTimestamp($record['expires_at'])
            );

            LoginHistory::record(
                $request,
                'otp_failed',
                $email,
                $user,
                'Kode OTP salah'
            );

            return back()->withErrors([
                'otp' => 'Kode OTP salah. Silakan periksa kembali.'
            ]);
        }

        if (!$user) {
            return redirect()->route('login');
        }

        Cache::forget($key);

        $request->session()->forget([
            'otp_email',
            'otp_expires_at',
            'otp_last_sent'
        ]);

        return $this->loginUser(
            $request,
            $user,
            'otp_success',
            'Login berhasil setelah verifikasi OTP'
        );
    }

    // =========================
    // KIRIM ULANG OTP
    // =========================

    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('otp_email');

        if (!$email) {
            return redirect()->route('login');
        }

        $wait = (int) $request->session()->get('otp_last_sent', 0)
            + (int) config('security.otp_resend_seconds', 60)
            - time();

        if ($wait > 0) {
            return back()->withErrors([
                'otp' => "Tunggu {$wait} detik sebelum meminta kode baru."
            ]);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login');
        }

        $sent = $this->sendOtp($request, $user);

        if (!$sent) {
            Cache::forget($this->otpKey($email));

            return back()->withErrors([
                'otp' => 'OTP gagal dikirim. Periksa pengaturan email.'
            ]);
        }

        $request->session()->put(
            'otp_expires_at',
            time() + ((int) config('security.otp_ttl_minutes', 5) * 60)
        );

        $request->session()->put('otp_last_sent', time());

        return back()->with('success', 'Kode OTP baru berhasil dikirim.');
    }

    // =========================
    // REGISTER
    // =========================

    public function showRegister()
    {
        return view('auth.register', [
            'captchaToken' => Captcha::issue(request()),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email')))
        ]);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers()
            ],
            'agree' => 'accepted',
        ], [
            'agree.accepted' => 'Anda harus menyetujui Terms of Service dan Privacy Policy.',
        ]);

        if (!Captcha::passes($request)) {
            return back()->withInput($request->only('name', 'email'))
                ->withErrors([
                    'captcha' => 'Verifikasi CAPTCHA gagal. Silakan coba lagi.'
                ]);
        }

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_PENGGUNA,
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    // =========================
    // SINGLE ACTIVE TAB
    // =========================

    public function claimTab(Request $request)
    {
        $data = $request->validate([
            'tab_id' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9-]{20,80}$/',
            ],
        ]);

        $user = Auth::user();

        $key = 'active_tab:' . $user->id . ':' .
            hash('sha256', $request->session()->getId());

        Cache::put(
            $key,
            $data['tab_id'],
            now()->addMinutes((int) config('session.lifetime', 120))
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Tab aktif berhasil diperbarui.',
        ]);
    }

    public function tabStatus(Request $request)
    {
        $data = $request->validate([
            'tab_id' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9-]{20,80}$/',
            ],
        ]);

        $user = Auth::user();

        $key = 'active_tab:' . $user->id . ':' .
            hash('sha256', $request->session()->getId());

        $activeTab = Cache::get($key);

        return response()->json([
            'registered' => $activeTab !== null,
            'active' => $activeTab !== null
                && hash_equals(
                    (string) $activeTab,
                    (string) $data['tab_id']
                ),
        ]);
    }

    // =========================
    // LOGOUT MANUAL
    // =========================

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            LoginHistory::record(
                $request,
                'logout',
                $user->email,
                $user,
                'Logout manual'
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda sudah keluar.');
    }

    // =========================
    // SESSION TIMEOUT
    // =========================

    public function timeout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $minutes = (int) config('security.idle_timeout_minutes', 5);
        $limit = $minutes * 60;

        $idle = time() - (int) $request->session()->get('last_activity', 0);

        if ($idle < $limit) {
            return redirect($user->homePath());
        }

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

        return redirect()->route('login')->with(
            'warning',
            "Sesi berakhir karena tidak ada aktivitas selama {$minutes} menit. Silakan login kembali."
        );
    }

    // =========================
    // KEEPALIVE
    // =========================

    public function keepalive(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Sesi sudah berakhir.'
            ], 401);
        }

        $request->session()->put('last_activity', time());

        return response()->noContent();
    }

    // =========================
    // HELPER LOGIN + NOTIFIKASI
    // =========================

    private function loginUser(
        Request $request,
        User $user,
        string $status,
        string $note
    ): RedirectResponse {
        Auth::login($user);

        $request->session()->regenerate();

        $request->session()->put('last_activity', time());

        LoginHistory::record(
            $request,
            $status,
            $user->email,
            $user,
            $note
        );

        try {
            $plainToken = Str::random(64);
            $expiresAt = now()->addMinutes(30);

            LoginAlertToken::create([
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $plainToken),
                'session_id' => $request->session()->getId(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'expires_at' => $expiresAt,
            ]);

            $confirmUrl = URL::temporarySignedRoute(
                'login-alert.show',
                $expiresAt,
                [
                    'token' => $plainToken,
                    'action' => 'confirm',
                ]
            );

            $rejectUrl = URL::temporarySignedRoute(
                'login-alert.show',
                $expiresAt,
                [
                    'token' => $plainToken,
                    'action' => 'reject',
                ]
            );

            Mail::to($user->email)->send(
                new LoginAlertMail(
                    $user,
                    $confirmUrl,
                    $rejectUrl,
                    now()->format('d-m-Y H:i:s'),
                    $request->ip() ?? 'Tidak diketahui',
                    $request->userAgent() ?? 'Perangkat tidak diketahui'
                )
            );

        } catch (\Throwable $e) {
            Log::error(
                'Gagal mengirim notifikasi login: ' . $e->getMessage()
            );
        }

        return redirect($user->homePath());
    }

    // =========================
    // HELPER BRUTE FORCE
    // =========================

    private function attemptKey(string $email): string
    {
        return 'login_attempts:' . sha1($email);
    }

    private function lockoutKey(string $email): string
    {
        return 'login_lockout:' . sha1($email);
    }

    private function otpKey(string $email): string
    {
        return 'login_otp:' . sha1($email);
    }

    private function hitAttempts(string $email): int
    {
        $key = $this->attemptKey($email);

        $lockoutMinutes = (int) config('security.login_lockout_minutes', 30);
        $max = (int) config('security.max_login_attempts', 5);

        Cache::add($key, 0, now()->addMinutes($lockoutMinutes));

        $attempts = (int) Cache::increment($key);

        if ($attempts >= $max) {
            Cache::put(
                $this->lockoutKey($email),
                true,
                now()->addMinutes($lockoutMinutes)
            );
        }

        return $attempts;
    }

    // =========================
    // HASH OTP
    // =========================

    private function hashOtp(string $code): string
    {
        return hash_hmac(
            'sha256',
            $code,
            (string) config('app.key')
        );
    }

    // =========================
    // KIRIM EMAIL OTP
    // =========================

    private function sendOtp(
        Request $request,
        User $user
    ): bool {
        $ttl = (int) config('security.otp_ttl_minutes', 5);

        $code = str_pad(
            (string) random_int(0, 999999),
            6,
            '0',
            STR_PAD_LEFT
        );

        Cache::put(
            $this->otpKey($user->email),
            [
                'hash' => $this->hashOtp($code),
                'expires_at' => now()->addMinutes($ttl)->timestamp,
                'tries' => 0,
            ],
            now()->addMinutes($ttl)
        );

        try {
            Mail::to($user->email)->send(
                new OtpMail($user, $code, $ttl)
            );

            LoginHistory::record(
                $request,
                'otp_sent',
                $user->email,
                $user,
                'Kode OTP berhasil dikirim ke email'
            );

            return true;

        } catch (\Throwable $e) {
            Log::error('Gagal mengirim OTP: ' . $e->getMessage());

            LoginHistory::record(
                $request,
                'otp_failed',
                $user->email,
                $user,
                'Gagal mengirim email OTP'
            );

            return false;
        }
    }
}
