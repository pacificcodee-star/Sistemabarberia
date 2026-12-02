<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#1450FB">
    <title>@yield('title', 'Ingresar') · {{ config('business.platform.name') }}</title>
    {{-- El acceso pertenece a la plataforma, no al negocio: el ícono de la pestaña es Turniqo. --}}
    <link rel="icon" href="{{ asset('images/turniqo-icon.svg') }}?v=2" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/turniqo-icon.svg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..800;1,9..144,300..800&family=JetBrains+Mono:wght@400..700&family=Manrope:wght@300..800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            /* Paleta Turniqo, la misma que la portada de la plataforma. */
            --navy-950: #07152a;
            --navy-900: #0b1c33;
            --navy-800: #102b50;
            --navy-700: #173b68;
            --blue-300: #7dbbff;
            --blue-400: #4aa3ff;
            --blue-500: #168bff;
            --aqua-300: #8fe3d0;
            --sand-100: #f5f8fc;
            --slate-300: #b8c8dc;
            --accent: var(--blue-300);
            --accent-strong: var(--blue-500);
            --accent-ink: #041a36;
            --line: var(--navy-700);
            --paper: var(--sand-100);
            --muted: var(--slate-300);
            --dur-ui: 240ms;
            --dur-large: 480ms;
            --ease-out: cubic-bezier(.22, 1, .36, 1);
        }

        @view-transition { navigation: auto; }
        ::view-transition-old(root) { animation-duration: 140ms; animation-timing-function: ease-in; }
        ::view-transition-new(root) { animation-duration: var(--dur-ui); animation-timing-function: var(--ease-out); }

        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-block-size: 100dvh;
            background: var(--navy-950);
            color: var(--paper);
            font-family: 'Manrope', system-ui, sans-serif;
        }
        a { color: var(--accent); }

        .login-shell { min-block-size: 100dvh; display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr); }
        .login-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(2.5rem, 5vw, 4.5rem);
            border-inline-end: 1px solid var(--line);
            background:
                radial-gradient(circle at 78% 12%, rgba(22, 139, 255, .28), transparent 38%),
                radial-gradient(circle at 12% 88%, rgba(143, 227, 208, .16), transparent 42%),
                linear-gradient(160deg, var(--navy-900), var(--navy-950));
            overflow: hidden;
        }
        .login-visual::before {
            content: "";
            position: absolute;
            inset-block-start: 0;
            inset-inline: 0;
            block-size: 3px;
            background: linear-gradient(90deg, var(--blue-500), var(--blue-300), var(--aqua-300));
        }
        .login-visual::after {
            content: "";
            position: absolute;
            inset-inline-end: -9rem;
            inset-block-end: -9rem;
            inline-size: 24rem;
            block-size: 24rem;
            border: 1px solid rgba(125, 187, 255, .16);
            border-radius: 50%;
            pointer-events: none;
        }
        .login-visual .brand-mark { inline-size: clamp(7rem, 14vw, 12rem); block-size: auto; display: block; }
        .login-visual h1 {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(2.6rem, 5vw, 4.6rem);
            font-weight: 400;
            letter-spacing: -.045em;
            line-height: .98;
            margin: clamp(2rem, 5vw, 3.5rem) 0 1.25rem;
        }
        .login-visual h1 em { color: var(--aqua-300); font-weight: 300; }
        .login-visual p { color: var(--muted); max-inline-size: 44ch; margin: 0; line-height: 1.75; }
        .feature-list { list-style: none; margin: 2rem 0 0; padding: 0; display: grid; gap: .85rem; }
        .feature-list li { display: flex; align-items: center; gap: .75rem; color: var(--paper); font-size: .92rem; }
        .feature-list i { color: var(--aqua-300); }
        .login-visual small { color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: .7rem; letter-spacing: .18em; text-transform: uppercase; }

        .login-form-wrap { display: flex; align-items: center; justify-content: center; padding: clamp(2rem, 6vw, 4rem) 1.5rem; }
        .login-card { inline-size: 100%; max-inline-size: 420px; }
        .back-link { display: inline-flex; align-items: center; gap: .5rem; min-block-size: 44px; margin-block-end: 1.25rem; color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: .7rem; font-weight: 500; letter-spacing: .16em; text-transform: uppercase; text-decoration: none; }
        .back-link:hover { color: var(--accent); }
        .login-card h2 { font-family: 'Fraunces', Georgia, serif; font-size: clamp(2.2rem, 4vw, 3rem); font-weight: 400; letter-spacing: -.04em; margin: 0 0 .6rem; }
        .login-card .lead-copy { color: var(--muted); margin: 0 0 2rem; }
        .forgot-link { display: inline-flex; align-items: center; min-block-size: 44px; color: var(--muted); font-size: .85rem; text-decoration: underline; text-underline-offset: 3px; }
        .forgot-link:hover { color: var(--accent); }

        .login-card .form-label { color: var(--paper); font-weight: 700; }
        .login-card .form-control {
            min-block-size: 48px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--navy-900);
            color: var(--paper);
            font-size: max(1rem, 1em);
        }
        .login-card .form-control::placeholder { color: #8ba3c0; }
        .login-card .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(125, 187, 255, .2); background: var(--navy-800); color: var(--paper); }
        .login-card .form-control.is-invalid { border-color: #ffb4b4; background: #3a1c26; }
        .password-field { position: relative; }
        .password-field .form-control { padding-inline-end: 56px; }
        .password-toggle { position: absolute; inset-block-start: 3px; inset-inline-end: 3px; inline-size: 44px; block-size: 44px; display: grid; place-items: center; border: 0; border-radius: 12px; background: transparent; color: var(--muted); cursor: pointer; }
        .password-toggle:hover { color: var(--accent); }
        .password-toggle:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .form-check-input { inline-size: 1.15em; block-size: 1.15em; background-color: var(--navy-900); border-color: var(--line); }
        .form-check-input:checked { background-color: var(--accent-strong); border-color: var(--accent-strong); }
        .form-check-input:focus { box-shadow: 0 0 0 3px rgba(125, 187, 255, .2); border-color: var(--accent); }
        .form-check-label { color: var(--muted); font-size: .9rem; }

        .login-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            inline-size: 100%; min-block-size: 52px; padding: .75rem 1.25rem;
            border: 1px solid var(--accent); border-radius: 999px;
            background: var(--accent); color: var(--accent-ink); font-weight: 800;
            transition: transform var(--dur-ui) var(--ease-out), background-color var(--dur-ui) var(--ease-out);
        }
        .login-btn:hover { transform: translateY(-2px); background: #a4d0ff; color: var(--accent-ink); }
        .login-btn:active { transform: translateY(0); }
        .login-btn[disabled] { opacity: .7; cursor: wait; }
        .spinner { inline-size: 1rem; block-size: 1rem; border: 2px solid rgba(4, 26, 54, .3); border-block-start-color: var(--accent-ink); border-radius: 50%; animation: tq-spin .7s linear infinite; }
        @keyframes tq-spin { to { transform: rotate(360deg); } }

        .login-card [data-enter] { animation: tq-login-enter var(--dur-large) var(--ease-out) both; }
        .login-card [data-enter]:nth-child(2) { animation-delay: 40ms; }
        .login-card [data-enter]:nth-child(3) { animation-delay: 80ms; }
        @keyframes tq-login-enter { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }

        @media (max-width: 900px) {
            .login-shell { grid-template-columns: 1fr; }
            .login-visual { display: none; }
        }
        @media (pointer: coarse) { .login-card .form-control, .password-toggle { min-block-size: 52px; } }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>
<main class="login-shell">
    <section class="login-visual" aria-hidden="true">
        <div>
            <img class="brand-mark" src="{{ asset('images/turniqo-logo-light.svg') }}" alt="" width="1200" height="420" fetchpriority="high">
            <h1>Tu negocio,<br><em>en orden.</em></h1>
            <p>{{ config('business.platform.name') }} reúne citas, turnos, ventas e historial de clientes en una sola plataforma, con los datos de cada negocio separados.</p>
            <ul class="feature-list">
                <li><i class="bi bi-check2-circle"></i> Reservas y turnos en tiempo real</li>
                <li><i class="bi bi-check2-circle"></i> Ventas y caja en un solo lugar</li>
                <li><i class="bi bi-check2-circle"></i> Historial verificado por WhatsApp</li>
                <li><i class="bi bi-check2-circle"></i> Enlace exclusivo y QR para cada negocio</li>
            </ul>
        </div>
        <small>Plataforma de gestión · {{ now()->year }}</small>
    </section>

    <section class="login-form-wrap" aria-label="Acceso a {{ config('business.platform.name') }}">
        <div class="login-card">
            @yield('card')
        </div>
    </section>
</main>
@stack('scripts')
</body>
</html>
