<x-guest-layout>
    <div class="auth-head">
        <h1>Create account</h1>
        <p>Set up your <span class="brand">MobiPOS</span> account</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="field">
            <label for="name">Name</label>
            <div class="inp-wrap">
                <input id="name" class="inp" type="text" name="name" value="{{ old('name') }}"
                       placeholder="Your name" required autofocus autocomplete="name">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
        </div>

        <div class="field">
            <label for="email">Email</label>
            <div class="inp-wrap">
                <input id="email" class="inp" type="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" required autocomplete="username">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
            </div>
        </div>

        <div class="field">
            <label for="password">Password</label>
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

        <button type="submit" class="btn">Register</button>
    </form>

    <div class="divider">or</div>

    <div class="foot">
        <a class="act" href="{{ route('login') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/></svg>
            Already registered? Log in
        </a>
    </div>
</x-guest-layout>
