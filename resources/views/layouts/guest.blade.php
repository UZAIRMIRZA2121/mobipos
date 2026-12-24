<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MobiPOS') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#4f46e5">
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" href="{{ asset('assets/logo/icon-192.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('assets/logo/apple-touch-icon.png') }}">

        <style>
            :root {
                --brand: #4f46e5;
                --brand-2: #7c3aed;
                --ink: #1e293b;
                --muted: #64748b;
                --line: #e6e8f0;
                --surface: #ffffff;
                --danger: #ef4444;
            }
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'DM Sans', -apple-system, sans-serif;
                color: var(--ink);
                min-height: 100vh;
                display: flex; align-items: center; justify-content: center;
                padding: 32px 18px;
                background:
                    radial-gradient(1100px 620px at 50% -10%, #eef0ff 0%, rgba(238,240,255,0) 60%),
                    radial-gradient(900px 600px at 100% 110%, #f3ecff 0%, rgba(243,236,255,0) 55%),
                    #f4f6fb;
            }
            .auth-card {
                width: 100%; max-width: 440px;
                background: var(--surface);
                border: 1px solid var(--line);
                border-radius: 22px;
                box-shadow: 0 30px 70px -24px rgba(31,41,99,0.28), 0 6px 18px rgba(15,23,42,0.05);
                padding: 42px 40px 34px;
            }
            .auth-logo {
                width: 78px; height: 78px; margin: 0 auto 18px; display: block;
                border-radius: 20px;
                box-shadow: 0 16px 34px -10px rgba(79,70,229,0.5);
            }
            .auth-head { text-align: center; margin-bottom: 30px; }
            .auth-head h1 { font-size: 25px; font-weight: 700; letter-spacing: -0.02em; }
            .auth-head p { font-size: 14.5px; color: var(--muted); margin-top: 6px; }
            .auth-head .brand { background: linear-gradient(90deg, var(--brand), var(--brand-2));
                -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; }

            .field { margin-bottom: 18px; }
            .field > label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 8px; }
            .inp-wrap { position: relative; display: flex; align-items: center; }
            .inp-wrap .ic { position: absolute; left: 15px; width: 18px; height: 18px; color: #94a3b8; pointer-events: none; }
            .inp {
                width: 100%; height: 50px; padding: 0 16px 0 44px;
                border: 1.5px solid var(--line); border-radius: 12px;
                font-family: inherit; font-size: 15px; color: var(--ink); background: #fff;
                transition: border-color .18s ease, box-shadow .18s ease;
            }
            .inp::placeholder { color: #a7afbd; }
            .inp:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 4px rgba(79,70,229,0.12); }
            .inp:focus + .ic, .inp-wrap:focus-within .ic { color: var(--brand); }

            .row { display: flex; align-items: center; justify-content: space-between; margin: -2px 0 22px; }
            .chk { display: inline-flex; align-items: center; gap: 9px; font-size: 13.5px; color: var(--muted); cursor: pointer; user-select: none; }
            .chk input { width: 17px; height: 17px; accent-color: var(--brand); cursor: pointer; }
            .link { font-size: 13.5px; font-weight: 600; color: var(--brand); text-decoration: none; }
            .link:hover { color: var(--brand-2); text-decoration: underline; }

            .btn {
                width: 100%; height: 52px; border: none; cursor: pointer;
                border-radius: 12px; color: #fff; font-family: inherit; font-size: 16px; font-weight: 600;
                background: linear-gradient(135deg, var(--brand) 0%, var(--brand-2) 100%);
                box-shadow: 0 14px 28px -10px rgba(79,70,229,0.6);
                transition: transform .12s ease, box-shadow .18s ease, filter .18s ease;
            }
            .btn:hover { filter: brightness(1.05); box-shadow: 0 18px 34px -10px rgba(79,70,229,0.68); }
            .btn:active { transform: translateY(1px) scale(0.995); }

            .divider { display: flex; align-items: center; gap: 14px; margin: 26px 0 20px; color: #94a3b8; font-size: 12.5px; }
            .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: var(--line); }

            .foot { display: flex; gap: 12px; }
            .foot .act {
                flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
                height: 46px; border: 1.5px solid var(--line); border-radius: 12px; background: #fff;
                color: #475569; font-family: inherit; font-size: 14px; font-weight: 600; cursor: pointer;
                text-decoration: none; transition: all .16s ease;
            }
            .foot .act svg { width: 17px; height: 17px; }
            .foot .act:hover { border-color: var(--brand); color: var(--brand); background: #f7f7ff; }

            .alert { padding: 11px 14px; border-radius: 10px; font-size: 13.5px; margin-bottom: 18px; }
            .alert-err { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
            .alert-ok { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
            .err { color: var(--danger); font-size: 12.5px; margin-top: 6px; }

            @media (max-width: 480px) { .auth-card { padding: 34px 24px 28px; } }
        </style>
    </head>
    <body>
        <div class="auth-card">
            <a href="/"><img src="{{ asset('assets/logo/main-logo.png') }}" alt="MobiPOS" class="auth-logo"></a>
            {{ $slot }}
        </div>

        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(() => {});
                });
            }
        </script>
    </body>
</html>
