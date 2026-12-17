@extends('layouts.guest')
@section('title', 'Verifikasi OTP')

@section('content')
<div class="auth-box">
    <h1>Verifikasi OTP</h1>
    <p class="sub">Masukkan kode 6 digit yang dikirim ke email <strong>{{ $email }}</strong>.</p>

    @include('partials.alerts')

    <form method="POST" action="{{ route('otp.verify') }}" autocomplete="off">
        @csrf
        <div class="form-group">
            <input type="text" name="otp" class="otp-input" inputmode="numeric" pattern="[0-9]{6}"
                   maxlength="6" placeholder="------" required autofocus>
            @error('otp') <div class="err">{{ $message }}</div> @enderror
        </div>

        <p class="muted" style="margin-bottom:14px;">
            Kode berlaku: <span class="timer" id="expire">--:--</span>
        </p>

        <button type="submit" class="btn block">Verifikasi &amp; Masuk</button>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}" style="margin-top:12px;">
        @csrf
        <button type="submit" id="resend" class="btn light block" disabled>Kirim ulang kode</button>
    </form>

    <p class="small-note"><a href="{{ route('login') }}">&larr; Kembali ke halaman login</a></p>
</div>
@endsection

@push('scripts')
<script>
(function () {
    var remaining = {{ (int) $remaining }};
    var resendIn = {{ (int) $resendIn }};
    var exp = document.getElementById('expire');
    var btn = document.getElementById('resend');

    function pad(n) { return (n < 10 ? '0' : '') + n; }

    function tick() {
        if (remaining > 0) {
            exp.textContent = pad(Math.floor(remaining / 60)) + ':' + pad(remaining % 60);
            remaining--;
        } else {
            exp.textContent = 'kedaluwarsa';
        }

        if (resendIn > 0) {
            btn.disabled = true;
            btn.textContent = 'Kirim ulang kode (' + resendIn + ' dtk)';
            resendIn--;
        } else {
            btn.disabled = false;
            btn.textContent = 'Kirim ulang kode';
        }
    }
    tick();
    setInterval(tick, 1000);
})();
</script>
@endpush
