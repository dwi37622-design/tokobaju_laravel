@if (\App\Support\Captcha::usesGoogle())
    <div class="form-group">
        <div class="g-recaptcha" data-sitekey="{{ config('security.recaptcha.site_key') }}"></div>
        @error('captcha') <div class="err">{{ $message }}</div> @enderror
    </div>
    @push('head')
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endpush
@else
    <div class="form-group">
        <input type="hidden" name="captcha_token" value="{{ $captchaToken }}">
        <label class="check robot">
            <input type="checkbox" name="not_robot" value="1" required>
            <span>Saya bukan robot</span>
        </label>
        {{-- honeypot: pengguna asli tidak melihat kolom ini, bot biasanya mengisinya --}}
        <div style="position:absolute; left:-9999px;" aria-hidden="true">
            <label>Website</label>
            <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>
        @error('captcha') <div class="err">{{ $message }}</div> @enderror
    </div>
@endif
