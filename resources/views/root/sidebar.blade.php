{{--
    Menú lateral del panel root.
    Usa exactamente el mismo sistema de diseño que el panel de negocios:
    clases .sidebar de public/css/admin-ui.css y comportamiento de
    public/vendor/sidebar/js/sidebar.js. Solo cambian los enlaces y la marca.
--}}
@php
    $user = auth()->user();
@endphp

<div class="sidebar-overlay" data-sidebar-overlay aria-hidden="true"></div>

<aside class="sidebar" id="sidebar" aria-label="Menú del panel root">
    <script>try{if(window.matchMedia('(min-width: 992px)').matches&&localStorage.getItem('sidebar:collapsed')==='1'){document.getElementById('sidebar').classList.add('close')}}catch(e){}</script>

    <header class="sidebar-header">
        <a href="{{ route('root.dashboard') }}" class="header-logo" title="Ir al panel root">
            <span class="header-logo-mark" style="background: transparent;">
                <img src="{{ asset('images/turniqo-icon.svg') }}" alt="" width="38" height="38">
            </span>
            <span class="header-logo-text">
                <strong>Turniqo</strong>
                <small>Panel root</small>
            </span>
        </a>
        <button type="button" class="sidebar-button-toggle" data-sidebar-collapse aria-controls="sidebar" aria-expanded="true" aria-label="Contraer menú" title="Contraer menú">
            <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>
    </header>

    <div class="sidebar-content">
        <form class="search-form" role="search" action="{{ url()->current() }}" title="Buscar en el menú">
            <i class="bi bi-search search-icon" aria-hidden="true"></i>
            <input class="search" type="search" placeholder="Buscar..." aria-label="Buscar en el menú" autocomplete="off">
        </form>
        <p class="sidebar-search-empty" data-sidebar-empty hidden>Sin resultados</p>

        <ul class="menu-sections">
            <x-sidebar.section title="Administración" tone="brand">
                <x-sidebar.item route="root.dashboard" active="root.dashboard" icon="bi bi-grid-1x2" label="Negocios" />
                <x-sidebar.item route="root.memberships.index" active="root.memberships.*" icon="bi bi-layered" label="Membresías" />
                <x-sidebar.item route="root.businesses.create" icon="bi bi-plus-square" label="Registrar negocio" />
            </x-sidebar.section>
        </ul>
    </div>

    <footer class="sidebar-footer">
        <div class="sidebar-user" title="{{ $user->name }}">
            <span class="sidebar-user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <span class="sidebar-user-info">
                <strong>{{ $user->name }}</strong>
                <small>Root</small>
            </span>
        </div>

        <div class="sidebar-tools">
            <button type="button" class="sidebar-icon-btn button-change-theme" aria-pressed="false" title="Cambiar a modo oscuro" aria-label="Cambiar a modo oscuro">
                <span class="icon-theme"><i class="bi bi-moon-stars" aria-hidden="true"></i></span>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-icon-btn is-danger" title="Cerrar sesión" aria-label="Cerrar sesión">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </footer>
</aside>
