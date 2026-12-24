<x-guest-layout>
    <div class="auth-head">
        <h1>Staff Login</h1>
        <p>Enter your email and the access code from your admin</p>
    </div>

    @if (session('status'))
        <div class="alert alert-ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('staff.login.post') }}">
        @csrf

        <div class="field">
            <label for="email">Staff Email</label>
            <div class="inp-wrap">
                <input id="email" class="inp" type="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" required autofocus autocomplete="username">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
            </div>
        </div>

        <div class="field">
            <label for="otp">Access Code (OTP)</label>
            <div class="inp-wrap">
                <input id="otp" class="inp" type="text" name="otp" inputmode="numeric"
                       placeholder="6-digit code" required autocomplete="off">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 2-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0 3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
            </div>
        </div>

        <button type="submit" class="btn">Staff Login</button>
    </form>

    <div class="divider">or</div>

    <div class="foot">
        <a class="act" href="{{ route('login') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back to Owner Login
        </a>
    </div>
</x-guest-layout>
