@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="auth-box">
    <h1>Masuk</h1>
    <p class="sub">Silakan login untuk melanjutkan belanja atau mengelola toko.</p>

    @include('partials.alerts')

    <form method="POST" action="{{ route('login.process') }}" autocomplete="off">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>

        @include('partials.captcha')

        <button type="submit" class="btn block">Masuk</button>
    </form>

    <p class="small-note">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a><br>
        Dengan masuk, Anda menyetujui
        <a href="{{ route('terms') }}" target="_blank">Terms of Service</a> dan
        <a href="{{ route('privacy') }}" target="_blank">Privacy Policy</a> kami.
        Salah password {{ config('security.max_login_attempts') }} kali akan mengirim kode OTP ke email akun.
    </p>
</div>
@endsection
