@extends('layouts.guest')
@section('title', 'Terms of Service')

@section('content')
<div class="auth-box wide legal">
    <h1>Terms of Service</h1>
    <p class="sub">Terakhir diperbarui: {{ now()->translatedFormat('d F Y') }}</p>

    <h2>1. Penerimaan Ketentuan</h2>
    <p>Dengan mendaftar atau masuk ke Fashion Store, Anda menyetujui ketentuan layanan ini.</p>

    <h2>2. Akun dan Keamanan</h2>
    <ul>
        <li>Anda bertanggung jawab menjaga kerahasiaan password dan kode OTP.</li>
        <li>Gunakan email pribadi yang aktif dan benar milik Anda.</li>
        <li>Salah memasukkan password beberapa kali akan memicu pengiriman kode OTP ke email akun.</li>
        <li>Sesi otomatis berakhir bila halaman dibiarkan tanpa aktivitas selama {{ config('security.idle_timeout_minutes') }} menit.</li>
    </ul>

    <h2>3. Penggunaan yang Dilarang</h2>
    <p>Dilarang mencoba mengakses akun orang lain, mengganggu layanan, atau menggunakan bot/otomasi tanpa izin.</p>

    <h2>4. Pesanan</h2>
    <p>Pesanan diproses sesuai ketersediaan stok. Toko berhak membatalkan pesanan bila terjadi kesalahan data atau stok.</p>

    <h2>5. Perubahan Ketentuan</h2>
    <p>Ketentuan dapat diperbarui sewaktu-waktu. Penggunaan layanan setelah perubahan berarti Anda menyetujuinya.</p>

    <p class="small-note"><a href="{{ route('privacy') }}">Privacy Policy</a> &middot; <a href="javascript:history.back()">Kembali</a></p>
</div>
@endsection
