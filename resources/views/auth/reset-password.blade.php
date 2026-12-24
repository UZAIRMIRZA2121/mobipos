<x-guest-layout>
    <div class="auth-head">
        <h1>Reset password</h1>
        <p>Choose a new password for your account</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="field">
            <label for="email">Email</label>
            <div class="inp-wrap">
                <input id="email" class="inp" type="email" name="email" value="{{ old('email', $request->email) }}"
                       placeholder="you@example.com" required autofocus autocomplete="username">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
            </div>
        </div>

        <div class="field">
            <label for="password">New Password</label>
            <div class="inp-wrap">
                <input id="password" class="inp" type="password" name="password"
                       placeholder="••••••••" required autocomplete="new-password">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            </div>
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm Password</label>
            <div class="inp-wrap">
                <input id="password_confirmation" class="inp" type="password" name="password_confirmation"
                       placeholder="••••••••" required autocomplete="new-password">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            </div>
        </div>

        <button type="submit" class="btn">Reset Password</button>
    </form>
</x-guest-layout>
