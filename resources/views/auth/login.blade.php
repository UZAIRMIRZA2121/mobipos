<x-guest-layout>
    <div class="auth-head">
        <h1>Welcome back</h1>
        <p>Sign in to your <span class="brand">MobiPOS</span> account</p>
    </div>

    @if (session('status'))
        <div class="alert alert-ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <div class="inp-wrap">
                <input id="email" class="inp" type="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" required autofocus autocomplete="username">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
            </div>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="inp-wrap">
                <input id="password" class="inp" type="password" name="password"
                       placeholder="••••••••" required autocomplete="current-password">
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            </div>
        </div>

        <div class="row">
            <label class="chk" for="remember_me">
                <input id="remember_me" type="checkbox" name="remember">
                <span>Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a class="link" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="btn">Log in</button>
    </form>

    <div class="divider">or</div>

    <div class="foot">
        <a class="act" href="{{ route('staff.login') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Staff Login
        </a>
        <button type="button" class="act" onclick="document.getElementById('publicBackupFile').click()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v5h-5"/></svg>
            Restore Backup
        </button>
        <input type="file" id="publicBackupFile" style="display:none" accept=".json" onchange="importPublicBackup(this)">
    </div>

    <script>
    async function importPublicBackup(input) {
        if (!input.files || input.files.length === 0) return;
        const file = input.files[0];

        if (!confirm('Are you sure you want to restore this backup? If a user with this email already exists, their data will be overwritten.')) {
            input.value = '';
            return;
        }

        const formData = new FormData();
        formData.append('backup_file', file);

        try {
            const res = await fetch('{{ route('api.settings.backup.import_public') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: formData
            });

            const data = await res.json();
            if (res.ok) {
                alert(data.message);
                window.location.href = '/dashboard';
            } else {
                alert(data.message || 'Error restoring backup');
            }
        } catch(err) {
            console.error(err);
            alert('Error connecting to server');
        } finally {
            input.value = '';
        }
    }
    </script>
</x-guest-layout>
