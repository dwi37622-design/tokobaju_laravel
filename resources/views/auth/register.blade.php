@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
<div class="auth-box">
    <h1>Daftar Akun</h1>
    <p class="sub">Gunakan email pribadi yang aktif, karena kode OTP dikirim ke email ini.</p>

    @include('partials.alerts')

    <form method="POST" action="{{ route('register.process') }}" autocomplete="off">
        @csrf

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="100">
            @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <div class="muted">Minimal 8 karakter, mengandung huruf dan angka.</div>
            @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Ulangi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <div class="form-group">
            <label class="check">
                <input type="checkbox" name="agree" value="1" {{ old('agree') ? 'checked' : '' }} required>
                <span>Saya menyetujui <a href="{{ route('terms') }}" target="_blank">Terms of Service</a>
                    dan <a href="{{ route('privacy') }}" target="_blank">Privacy Policy</a>.</span>
            </label>
            @error('agree') <div class="err">{{ $message }}</div> @enderror
        </div>

        @include('partials.captcha')

        <button type="submit" class="btn block">Daftar</button>
    </form>

    <p class="small-note">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection
