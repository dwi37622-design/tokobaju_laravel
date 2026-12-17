<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color:#333;">
    <p>Halo, {{ $user->name }}.</p>
    <p>Kami mendeteksi beberapa kali kesalahan password pada akun Anda. Gunakan kode OTP berikut untuk masuk:</p>
    <p style="font-size:32px; font-weight:bold; letter-spacing:6px; color:#d16b85;">{{ $code }}</p>
    <p>Kode berlaku selama <strong>{{ $minutes }} menit</strong>. Jangan bagikan kode ini kepada siapa pun.</p>
    <p>Jika ini bukan Anda, abaikan email ini dan segera ganti password Anda.</p>
</body>
</html>
