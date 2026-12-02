<!DOCTYPE html>
<html lang="es">
<head>
    {{-- Mismo sistema de diseño y colores que el panel de admin@barberia.com --}}
    <script src="{{ asset('js/error-guard.js') }}?v={{ @filemtime(public_path('js/error-guard.js')) }}"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Panel root') · {{ config('business.platform.name', 'Turniqo') }}</title>
    {{-- Lo que promociona Turniqo usa su propia marca; los negocios usan la suya. --}}
    <link rel="icon" href="{{ asset('images/turniqo-icon.svg') }}?v=3" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/turniqo-icon.svg') }}?v=3">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400..700&family=JetBrains+Mono:wght@400..600&family=Manrope:wght@400..800&display=swap" rel="stylesheet">
    <script src="{{ asset('js/panel.js') }}?v={{ @filemtime(public_path('js/panel.js')) }}"></script>
    <link rel="stylesheet" href="{{ asset('css/admin-ui.css') }}?v={{ @filemtime(public_path('css/admin-ui.css')) }}">
    <script>(function(r){r.classList.add('sidebar-preload');try{var t=localStorage.getItem('admin:theme')||localStorage.getItem('sidebar:theme')||localStorage.getItem('sidebarTheme');if(t==='dark'){r.classList.add('admin-dark');r.setAttribute('data-bs-theme','dark')}}catch(e){}})(document.documentElement)</script>
    <style>
        /* Solo piezas propias del root; los colores vienen de admin-ui.css. */
        .table-wrap { overflow: auto; max-inline-size: 100%; max-block-size: min(620px, 80vh); container-type: inline-size; border-radius: var(--ui-radius); }
        .table-wrap table { min-inline-size: 720px; inline-size: 100%; }
        .table-wrap thead { position: sticky; inset-block-start: 0; z-index: 2; background: var(--ui-surface-2); }
        .table-wrap tbody th { position: sticky; inset-inline-start: 0; z-index: 1; background: var(--ui-surface); }
        .qr-thumb { inline-size: 68px; block-size: 68px; padding: 4px; border: 1px solid var(--ui-border); border-radius: var(--ui-radius-sm); background: var(--ui-surface); }
        @container (width < 720px) {
            .table-wrap { max-block-size: none; overflow: visible; }
            .table-wrap table, .table-wrap tbody, .table-wrap tr, .table-wrap th, .table-wrap td { display: block; min-inline-size: 0; inline-size: 100%; }
            .table-wrap thead { display: none; }
            .table-wrap tr { margin-block-end: 1rem; padding: 1rem; border: 1px solid var(--ui-border); border-radius: var(--ui-radius); background: var(--ui-surface); }
            .table-wrap tbody th { position: static; padding: 0 0 .6rem; border: 0; background: transparent; font-size: 1.05rem; }
            .table-wrap td { padding: .35rem 0; border: 0; display: flex; gap: .5rem; justify-content: space-between; }
            .table-wrap td::before { content: attr(data-label) ': '; color: var(--ui-text-3); font-weight: 600; text-align: start; }
            .table-wrap td[data-label=""]::before { content: none; }
        }
        :is(:user-invalid, .user-invalid-fallback).form-control,
        :is(:user-invalid, .user-invalid-fallback).form-select {
            border-color: var(--ui-danger);
            background-color: var(--ui-danger-soft);
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; } }
    </style>
    @stack('styles')
    @include('partials.speculation-rules')
</head>
<body data-tone="brand">
<a class="visually-hidden-focusable" href="#root-content">Saltar al contenido principal</a>
<div class="app-shell">
    @include('root.sidebar')

    <main class="main-content" id="root-content" tabindex="-1">
        <div class="topbar">
            <div class="topbar-title">
                <x-sidebar.open-button class="btn btn-icon mobile-nav-toggle" />
                <span class="page-icon" aria-hidden="true"><i class="bi bi-grid-1x2"></i></span>
                <div>
                    <h1>@yield('title', 'Panel root')</h1>
                    <div class="date">{{ now()->locale('es')->translatedFormat('l, d \d\e F \d\e Y') }}</div>
                </div>
            </div>
            <div class="topbar-actions">
                @yield('actions')
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button class="btn btn-outline-dark btn-icon" type="submit" title="Cerrar sesión" aria-label="Cerrar sesión">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex gap-2" role="status">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>{{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-warning alert-dismissible fade show d-flex gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i><span>{{ session('error') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger d-flex gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                <div>
                    <strong>Revisa la información:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="{{ asset('vendor/sidebar/js/sidebar.js') }}?v={{ @filemtime(public_path('vendor/sidebar/js/sidebar.js')) }}"></script>
<script src="{{ asset('js/form-validation.js') }}?v={{ @filemtime(public_path('js/form-validation.js')) }}" defer></script>
<script>
    // Mismo color de gráficas que el panel del negocio (data-tone del body).
    window.panelTone = function (alpha) {
        var hex = getComputedStyle(document.body).getPropertyValue('--tone').trim() || '#b32533';
        if (alpha === undefined || hex.charAt(0) !== '#') return hex;
        var n = parseInt(hex.slice(1), 16);
        return 'rgba(' + (n >> 16 & 255) + ', ' + (n >> 8 & 255) + ', ' + (n & 255) + ', ' + alpha + ')';
    };
    (function () {
        if (!window.Chart) return;
        function palette() {
            var dark = document.documentElement.classList.contains('admin-dark');
            return { text: dark ? '#CBD5E1' : '#6b6356', grid: dark ? 'rgba(255,255,255,.08)' : 'rgba(22,22,22,.05)' };
        }
        function applyDefaults() {
            var p = palette();
            Chart.defaults.color = p.text;
            Chart.defaults.borderColor = p.grid;
            return p;
        }
        applyDefaults();
        document.addEventListener('admin:themechange', function () {
            var p = applyDefaults();
            Object.values(Chart.instances || {}).forEach(function (chart) {
                var scales = (chart.options && chart.options.scales) || {};
                Object.keys(scales).forEach(function (k) {
                    var sc = scales[k];
                    if (sc.ticks) sc.ticks.color = p.text;
                    if (sc.grid) sc.grid.color = p.grid;
                });
                var legend = chart.options.plugins && chart.options.plugins.legend;
                if (legend && legend.labels) legend.labels.color = p.text;
                chart.update('none');
            });
        });
        window.addEventListener('load', function () {
            if (document.documentElement.classList.contains('admin-dark')) document.dispatchEvent(new Event('admin:themechange'));
        });
    })();
    // Al imprimir siempre se usa el tema claro, igual que en el panel del negocio.
    (function () {
        var root = document.documentElement, wasDark = false;
        window.addEventListener('beforeprint', function () {
            wasDark = root.classList.contains('admin-dark');
            if (wasDark) { root.classList.remove('admin-dark'); root.removeAttribute('data-bs-theme'); }
        });
        window.addEventListener('afterprint', function () {
            if (wasDark) { root.classList.add('admin-dark'); root.setAttribute('data-bs-theme', 'dark'); }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
