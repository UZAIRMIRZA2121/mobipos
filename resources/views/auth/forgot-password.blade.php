<x-guest-layout>
    <div class="auth-head">
        <h1>Forgot password?</h1>
        <p>Enter your email and we'll send you a reset link</p>
    </div>

    @if (session('status'))
        <div class="alert alert-ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <div class="inp-wrap">
                <input id="email" class="inp" type="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" required autofocus autocomplete="username">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
            </div>
        </div>

        <button type="submit" class="btn">Email Password Reset Link</button>
    </form>

    <div class="divider">or</div>

    <div class="foot">
        <a class="act" href="{{ route('login') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back to Login
        </a>
    </div>
</x-guest-layout>
