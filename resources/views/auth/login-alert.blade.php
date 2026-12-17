@extends('layouts.guest')

@section('title', 'Konfirmasi Login')

@section('content')
<div class="auth-box">
    <h1>Konfirmasi Aktivitas Login</h1>

    <p class="sub">
        Halo, {{ $user->name }}. Silakan konfirmasi aktivitas login akun Anda.
    </p>

    @include('partials.alerts')

    @if($action === 'confirm')
        <p>Apakah benar Anda yang melakukan login?</p>

        <form method="POST"
              action="{{ route('login-alert.confirm', ['token' => $token]) }}">
            @csrf
            <button type="submit" class="btn block">
                INI SAYA
            </button>
        </form>
    @else
        <p>
            Jika Anda tidak mengenali aktivitas login tersebut,
            pilih tombol di bawah untuk mengakhiri seluruh sesi akun.
        </p>

        <form method="POST"
              action="{{ route('login-alert.reject', ['token' => $token]) }}">
            @csrf
            <button type="submit"
                    class="btn block"
                    style="background:#dc3545;">
                BUKAN SAYA
            </button>
        </form>
    @endif

    <p class="small-note">
        Tindakan ini hanya dapat dilakukan menggunakan tautan email yang masih berlaku.
    </p>
</div>
@endsection
