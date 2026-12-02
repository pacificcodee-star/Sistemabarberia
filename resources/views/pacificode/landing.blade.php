<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $activeTab === 'inicio' ? $systemName.' · Sistema de barbería' : $tabLabels[$activeTab].' · '.$systemName }}</title>
    <meta name="description" content="{{ $systemName }}: citas, turnos, ventas e historial de clientes para barberías. Enlace exclusivo, código QR propio y datos completamente independientes.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" href="{{ asset('images/turniqo-icon.svg') }}?v=3" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/turniqo-icon.svg') }}?v=3">
    <meta name="theme-color" content="#1450FB">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_CO">
    <meta property="og:site_name" content="{{ $systemName }}">
    <meta property="og:title" content="{{ $systemName }} · Gestión para barberías">
    <meta property="og:description" content="Citas, turnos, ventas e historial con enlace propio y QR. Cada negocio, independiente.">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <script type="application/ld+json">{!! $schemaJson !!}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/turniqo-promo.css') }}?v={{ @filemtime(public_path('css/turniqo-promo.css')) }}">
</head>
<body>
    <a class="skip-link" href="#main">Saltar al contenido principal</a>

    <header class="site-header" data-header>
        <nav class="nav container" aria-label="Navegación principal">
            <a class="brand" href="{{ route('pacificode.promo') }}" aria-label="{{ $systemName }} · Inicio">
                <img src="{{ asset('images/turniqo-logo-light.svg') }}" alt="{{ $systemName }}" width="120" height="42">
            </a>
            <ul class="nav-links" data-nav-links>
                @foreach($tabLinks as $key => $tab)
                    <li><a href="{{ $tab['url'] }}" @if($activeTab === $key) aria-current="page" @endif>{{ $tab['label'] }}</a></li>
                @endforeach
            </ul>
            <a class="btn btn-blue btn-sm nav-cta" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Hablar con Asesor</a>
            <button class="nav-toggle" type="button" data-nav-toggle aria-controls="nav-links" aria-expanded="false" aria-label="Abrir menú">
                <span class="nav-toggle-icon" aria-hidden="true">☰</span>
            </button>
        </nav>
    </header>

    <main id="main">
        @if($activeTab === 'inicio')
            <section class="hero" aria-labelledby="hero-title">
                <div class="container hero-grid">
                    <div class="hero-copy" data-enter>
                        <p class="eyebrow">Software para barberías</p>
                        <h1 id="hero-title">Tu barbería,<br><span>bajo control.</span></h1>
                        <p class="hero-lead">Citas, turnos, ventas e historial de clientes en un solo sistema. Con tu enlace, tu QR y tus datos separados de cualquier otro negocio.</p>
                        <p class="hero-exact">Enlace exclusivo, código QR propio y datos completamente independientes.</p>
                        <div class="hero-actions">
                            <a class="btn btn-cream" href="{{ $tabLinks['servicios']['url'] }}">Conocer los módulos</a>
                            <a class="btn btn-outline-light" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Hablar con Asesor</a>
                        </div>
                    </div>
                    <div class="hero-logo" data-enter>
                        <img src="{{ asset('images/turniqo-logo-light.svg') }}" alt="Logotipo de {{ $systemName }}" width="1200" height="420">
                        <p>{{ $platform['tagline'] ?? 'Gestión inteligente de turnos' }}</p>
                    </div>
                </div>
            </section>

            <div class="marquee" aria-label="Lo que incluye Turniqo">
                <div class="marquee-track" data-marquee>
                    <div class="marquee-group">
                        @foreach(['Citas', 'Turnos', 'WhatsApp', 'Ventas', 'Barberos', 'Reseñas', 'Reportes', 'QR propio'] as $topic)
                            <span class="topic">{{ $topic }}</span>
                        @endforeach
                    </div>
                    <div class="marquee-group" aria-hidden="true">
                        @foreach(['Citas', 'Turnos', 'WhatsApp', 'Ventas', 'Barberos', 'Reseñas', 'Reportes', 'QR propio'] as $topic)
                            <span class="topic">{{ $topic }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <section class="section section-light" aria-labelledby="promise-title">
                <div class="container">
                    <p class="eyebrow eyebrow-dark">EmPIEZA HOY</p>
                    <h2 id="promise-title" class="section-title">TODO LISTO PARA TU NEGOCIO</h2>
                    <div class="feature-grid">
                        @foreach([
                            ['bi-link-45deg', 'Enlace propio', 'Comparte una sola dirección con tus clientes.'],
                            ['bi-qr-code', 'QR exclusivo', 'Imprime tu código y recibe reservas desde cualquier lugar.'],
                            ['bi-shield-lock', 'Datos separados', 'Tu catálogo, equipo y ventas no se mezclan con otros negocios.'],
                        ] as $feature)
                            <article class="feature-card">
                                <span class="feature-icon"><span class="icon-glyph" aria-hidden="true">{{ ['bi-link-45deg' => '↗', 'bi-qr-code' => '▦', 'bi-shield-lock' => '✓'][$feature[0]] }}</span></span>
                                <h3>{{ $feature[1] }}</h3>
                                <p>{{ $feature[2] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="section section-dark" aria-labelledby="plans-preview-title">
                <div class="container plans-preview">
                    <div>
                        <p class="eyebrow">MEMBRESÍAS</p>
                        <h2 id="plans-preview-title" class="section-title">ELIGE CÓMO QUIERES CRECER</h2>
                        <p>Cada membresía activa solo los módulos que tu negocio necesita. Puedes cambiarla cuando lo necesites.</p>
                        <a class="btn btn-cream" href="{{ $tabLinks['membresias']['url'] }}">Ver membresías</a>
                    </div>
                    <div class="preview-cards">
                        @foreach($plans->take(3) as $plan)
                            <article class="preview-card">
                                <span>{{ $plan->name }}</span>
                                <strong>{{ $plan->priceLabel() }}</strong>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($activeTab === 'servicios')
            <section class="section section-light page-section" aria-labelledby="modules-title">
                <div class="container">
                    <p class="eyebrow eyebrow-dark">MÓDULOS</p>
                    <h1 id="modules-title" class="section-title">CADA HERRAMIENTA, EN SU LUGAR</h1>
                    <p class="section-lead">Activa solo lo que tu membresía incluye. Todo funciona junto y cada negocio conserva su información.</p>
                    <div class="feature-grid feature-grid-modules">
                        @foreach($modulesCatalog as $module)
                            <article class="feature-card">
                                <span class="feature-icon"><span class="icon-glyph" aria-hidden="true">{{ ['bi-calendar2-check' => '▦', 'bi-scissors' => '✂', 'bi-cash-coin' => '$', 'bi-people' => '◉', 'bi-whatsapp' => '◉', 'bi-star' => '★', 'bi-wallet2' => '▣', 'bi-box-seam' => '▤', 'bi-graph-up' => '↗', 'bi-clock-history' => '◷'][$module['icon']] ?? '•' }}</span></span>
                                <h2>{{ $module['label'] }}</h2>
                                <p>{{ $module['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($activeTab === 'membresias')
            <section class="section section-light page-section" aria-labelledby="memberships-title">
                <div class="container">
                    <p class="eyebrow eyebrow-dark">MEMBRESÍAS</p>
                    <h1 id="memberships-title" class="section-title">UN PLAN PARA CADA NEGOCIO</h1>
                    <p class="section-lead">El root configura las membresías y define los módulos de cada una. Al registrar tu negocio, solo se activan los módulos de tu plan.</p>
                    <div class="pricing-grid">
                        @forelse($plans as $plan)
                            <article class="price-card @if($plan->featured) is-featured @endif">
                                @if($plan->featured)<span class="price-badge">Más elegido</span>@endif
                                <h2>{{ $plan->name }}</h2>
                                <p class="price-tagline">{{ $plan->tagline }}</p>
                                <p class="price">{{ $plan->priceLabel() }}</p>
                                <p class="price-duration">Vigencia: {{ $plan->duration_days }} días</p>
                                <h3>Incluye</h3>
                                <ul>
                                    @foreach($plan->moduleKeys() as $module)
                                        <li><span aria-hidden="true">✓</span> {{ $modulesCatalog[$module]['label'] ?? $module }}</li>
                                    @endforeach
                                </ul>
                                <h3>Beneficios</h3>
                                <ul>
                                    @foreach($plan->benefitList() as $benefit)
                                        <li><span aria-hidden="true">✓</span> {{ $benefit }}</li>
                                    @endforeach
                                </ul>
                                <a class="btn @if($plan->featured) btn-blue @else btn-outline-dark @endif" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Hablar con Asesor</a>
                            </article>
                        @empty
                            <p>Próximamente publicaremos las membresías disponibles.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        @endif

        @if($activeTab === 'mision-vision')
            <section class="section section-light page-section" aria-labelledby="mission-title">
                <div class="container narrow">
                    <p class="eyebrow eyebrow-dark">NUESTRO PROPÓSITO</p>
                    <h1 id="mission-title" class="section-title">MISIÓN Y VISIÓN</h1>
                    <article class="prose-card">
                        <h2>Misión</h2>
                        <p>Simplificar la operación diaria de las barberías con herramientas claras, seguras y fáciles de usar, para que cada negocio atienda mejor a sus clientes.</p>
                        <h2>Visión</h2>
                        <p>Ser la plataforma de gestión preferida por los negocios de belleza y cuidado personal, respetando su identidad y la privacidad de su información.</p>
                    </article>
                </div>
            </section>
        @endif

        @if($activeTab === 'contacto')
            <section class="section section-blue page-section" aria-labelledby="contact-title">
                <div class="container narrow contact">
                    <p class="eyebrow">CONTACTO</p>
                    <h1 id="contact-title" class="section-title">HABLEMOS DE TU BARBERÍA</h1>
                    <p class="section-lead">Cuéntanos qué necesitas y te ayudamos a elegir la membresía y los módulos adecuados.</p>
                    @if(! empty($queryTypes))
                        <p class="contact-query-types"><strong>Tipo de consulta:</strong> {{ implode(' · ', $queryTypes) }}</p>
                    @endif
                    <a class="btn btn-cream" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Hablar con Asesor</a>
                    <a class="contact-mail" href="mailto:{{ $support['email'] ?? '' }}">{{ $support['email'] ?? '' }}</a>
                </div>
            </section>
        @endif

        @if($activeTab !== 'contacto')
            <section class="section section-blue" aria-labelledby="cta-title">
                <div class="container contact">
                    <p class="eyebrow">¿LISTO PARA EMPEZAR?</p>
                    <h2 id="cta-title" class="section-title">TU SIGUIENTE CLIENTE YA ESTÁ BUSCANDO</h2>
                    <a class="btn btn-cream" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">Hablar con Asesor</a>
                </div>
            </section>
        @endif
    </main>

    <footer class="site-footer">
        <div class="container">
            <nav class="footer-links" aria-label="Enlaces legales y de contacto">
                <a href="{{ route('pacificode.promo') }}">Inicio</a>
                @foreach($tabLinks as $key => $tab)
                    @if($key !== 'inicio')<a href="{{ $tab['url'] }}" @if($activeTab === $key) aria-current="page" @endif>{{ $tab['label'] }}</a>@endif
                @endforeach
                <a href="{{ route('legal.privacy') }}">Privacidad</a>
                <a href="{{ route('legal.notice') }}">Aviso legal</a>
                <a href="{{ route('legal.cookies') }}">Cookies</a>
            </nav>
            <img class="footer-logo" src="{{ asset('images/turniqo-logo-light.svg') }}" alt="{{ $systemName }}" width="1200" height="420" loading="lazy">
            <p class="footer-note">{{ $provider }} · {{ $systemName }}</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.querySelector('[data-nav-toggle]');
            const links = document.getElementById('nav-links');
            toggle.addEventListener('click', () => {
                const open = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!open));
                links.classList.toggle('is-open', !open);
            });
            const header = document.querySelector('[data-header]');
            const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
            onScroll();
            addEventListener('scroll', onScroll, { passive: true });
        });
    </script>
</body>
</html>
