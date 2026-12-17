@extends('layouts.guest')
@section('title', 'Privacy Policy')

@section('content')
<div class="auth-box wide legal">
    <h1>Privacy Policy</h1>
    <p class="sub">Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}</p>

    <h2>1. Data yang Kami Kumpulkan</h2>
    <ul>
        <li>Data akun: nama, alamat email, dan password (disimpan dalam bentuk hash, bukan teks asli).</li>
        <li>Data transaksi: isi keranjang, pesanan, dan alamat pengiriman.</li>
        <li>Data keamanan: riwayat login berupa waktu, alamat IP, jenis perangkat/browser, dan status (berhasil/gagal).</li>
    </ul>

    <h2>2. Tujuan Penggunaan</h2>
    <p>Data dipakai untuk autentikasi, memproses pesanan, serta mendeteksi dan mencegah akses yang mencurigakan.</p>

    <h2>3. Kode OTP</h2>
    <p>Kode OTP dikirim ke email akun, berlaku singkat, dan hanya dapat dipakai sekali. Jangan bagikan kode kepada siapa pun.</p>

    <h2>4. Akses Data</h2>
    <p>Riwayat login hanya dapat dilihat oleh Super Admin. Kami tidak menjual data pribadi Anda.</p>

    <h2>5. Hak Anda</h2>
    <p>Anda dapat meminta koreksi atau penghapusan akun melalui administrator toko.</p>

    <p class="small-note"><a href="{{ route('terms') }}">Terms of Service</a> &middot; <a href="javascript:history.back()">Kembali</a></p>
</div>
@endsection
