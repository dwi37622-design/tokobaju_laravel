# Fashion Store – Fitur Keamanan Login (Laravel)

## Cara menjalankan (Laragon / Windows)

1. Nyalakan **MySQL** di Laragon. Pastikan database `db_toko_baju` ada (sesuai `.env`).
2. Di folder proyek, jalankan:
   ```
   php artisan migrate:fresh --seed
   php artisan serve
   ```
   > `migrate:fresh` menghapus semua tabel di `db_toko_baju` lalu membuatnya ulang.
3. Buka http://localhost:8000

## Akun contoh (dibuat oleh seeder)

| Role        | Email default                | Password        |
|-------------|------------------------------|-----------------|
| Super Admin | superadmin@tokobaju.test     | `Tokobaju#2026` |
| Admin       | admin@tokobaju.test          | `Tokobaju#2026` |
| Pengguna    | pengguna@tokobaju.test       | `Tokobaju#2026` |

Agar kode OTP masuk ke **email pribadi** Anda, tambahkan di `.env` sebelum `migrate:fresh --seed`:

```
SEED_SUPERADMIN_EMAIL=emailanda@gmail.com
SEED_ADMIN_EMAIL=emailanda+admin@gmail.com
SEED_USER_EMAIL=emailanda+user@gmail.com
```
(`+admin` / `+user` adalah alias Gmail: tetap masuk ke inbox yang sama, tetapi dianggap email berbeda oleh aplikasi.)
Ganti password contoh setelah login pertama.

## Mengirim OTP ke email asli (Gmail SMTP)

1. Aktifkan **Verifikasi 2 Langkah** di akun Google → buat **App Password** (16 karakter).
2. Ubah bagian MAIL di `.env`:
   ```
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_SCHEME=null
   MAIL_USERNAME=emailanda@gmail.com
   MAIL_PASSWORD=app-password-16-karakter
   MAIL_FROM_ADDRESS=emailanda@gmail.com
   MAIL_FROM_NAME="Fashion Store"
   ```
3. `php artisan config:clear`

Selama `MAIL_MAILER=log` (bawaan), isi email OTP hanya ditulis ke `storage/logs/laravel.log` (berguna untuk uji coba tanpa SMTP).

## Fitur yang ditambahkan

- **Login 3 role**: super_admin, admin, pengguna – dashboard & menu berbeda per role (`RoleMiddleware`).
- **OTP**: salah password 3x → kode 6 digit dikirim ke email akun, berlaku 5 menit (ada timer hitung mundur), maksimal 5 kali salah input, kirim ulang tiap 60 detik. OTP benar → langsung masuk.
- **Terms of Service & Privacy Policy** di halaman login/daftar (`/terms`, `/privacy`).
- **"Saya bukan robot"**: kotak centang bawaan (token sesi + honeypot + minimal waktu isi form). Bisa diganti Google reCAPTCHA v2 dengan mengisi `RECAPTCHA_SITE_KEY` dan `RECAPTCHA_SECRET_KEY` di `.env`.
- **Riwayat login (super admin)**: waktu, email, role, status, keterangan, IP, browser – bisa difilter.
- **Kelola pengguna (super admin)**: tambah, edit (nama, email, role, password), hapus. Tidak bisa menghapus akun sendiri / satu-satunya super admin.
- **Toko**: pengguna (katalog, keranjang, checkout, riwayat pesanan); admin & super admin (kelola produk dan pesanan).
- **Auto-logout 5 menit**: JavaScript di browser + pengecekan di server (`CheckIdleTimeout`). Ubah lewat `IDLE_TIMEOUT_MINUTES` di `.env`.
- Tambahan keamanan: CSRF, password di-hash, regenerasi sesi saat login, throttle login/OTP/daftar, pesan error login generik, header keamanan (`X-Frame-Options`, dll.), halaman setelah login tidak di-cache, cek kepemilikan data (keranjang/pesanan) agar tidak bisa dibuka user lain.

## File utama

- `app/Http/Controllers/AuthController.php` – login, OTP, register, logout, timeout
- `app/Http/Middleware/CheckIdleTimeout.php`, `RoleMiddleware.php`, `SecurityHeaders.php`
- `app/Support/Captcha.php`, `app/Mail/OtpMail.php`
- `app/Http/Controllers/SuperAdminController.php` – kelola pengguna & riwayat login
- `config/security.php` – semua pengaturan keamanan
- `routes/web.php`
