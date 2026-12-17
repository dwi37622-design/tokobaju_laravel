<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemberitahuan Login</title>
</head>
<body style="font-family:Arial,sans-serif;color:#333;line-height:1.6;">
    <div style="max-width:600px;margin:auto;padding:25px;border:1px solid #ddd;border-radius:10px;">
        <h2>Pemberitahuan Login Akun</h2>

        <p>Halo, <strong>{{ $user->name }}</strong>.</p>

        <p>Akun Anda baru saja berhasil login ke {{ config('app.name') }}.</p>

        <p><strong>Informasi login:</strong></p>
        <ul>
            <li>Waktu: {{ $loginTime }}</li>
            <li>Alamat IP: {{ $ipAddress }}</li>
            <li>Perangkat: {{ $device }}</li>
        </ul>

        <p>Apakah Anda mengenali aktivitas login ini?</p>

        <p>
            <a href="{{ $confirmUrl }}"
               style="display:inline-block;background:#198754;color:white;padding:12px 20px;text-decoration:none;border-radius:6px;">
                INI SAYA
            </a>
        </p>

        <p>
            <a href="{{ $rejectUrl }}"
               style="display:inline-block;background:#dc3545;color:white;padding:12px 20px;text-decoration:none;border-radius:6px;">
                BUKAN SAYA
            </a>
        </p>

        <p style="font-size:13px;color:#777;">
            Tautan hanya berlaku sementara dan hanya dapat digunakan satu kali.
            Jika Anda tidak melakukan login, pilih BUKAN SAYA.
        </p>
    </div>
</body>
</html>
