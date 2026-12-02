{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
@php
    // Páginas públicas indexables, con su prioridad. lastmod = última vez que cambió el código de la vista.
    $pages = [
        ['url' => route('pacificode.promo'), 'view' => 'pacificode/landing', 'priority' => '1.0', 'freq' => 'weekly'],
        ['url' => route('landing'), 'view' => 'landing', 'priority' => '0.8', 'freq' => 'weekly'],
        ['url' => route('public.booking'), 'view' => 'public/booking', 'priority' => '0.9', 'freq' => 'weekly'],
        ['url' => route('public.services'), 'view' => 'public/services', 'priority' => '0.9', 'freq' => 'weekly'],
        ['url' => route('public.barbers'), 'view' => 'public/barbers', 'priority' => '0.8', 'freq' => 'monthly'],
        ['url' => route('public.reviews'), 'view' => 'public/reviews', 'priority' => '0.7', 'freq' => 'weekly'],
        ['url' => route('public.about'), 'view' => 'public/about', 'priority' => '0.6', 'freq' => 'monthly'],
        ['url' => route('public.contact'), 'view' => 'public/contact', 'priority' => '0.8', 'freq' => 'monthly'],
        ['url' => route('legal.notice'), 'view' => 'public/legal/aviso-legal', 'priority' => '0.2', 'freq' => 'yearly'],
        ['url' => route('legal.privacy'), 'view' => 'public/legal/privacidad', 'priority' => '0.2', 'freq' => 'yearly'],
        ['url' => route('legal.cookies'), 'view' => 'public/legal/cookies', 'priority' => '0.2', 'freq' => 'yearly'],
    ];

    foreach (['servicios', 'membresias', 'mision-vision', 'contacto'] as $tab) {
        $pages[] = [
            'url' => route('pacificode.promo.tab', $tab),
            'view' => 'pacificode/landing',
            'priority' => '0.7',
            'freq' => 'monthly',
        ];
    }
@endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($pages as $page)
    @php $file = resource_path('views/'.$page['view'].'.blade.php'); @endphp
    <url>
        <loc>{{ $page['url'] }}</loc>
        @if(file_exists($file))<lastmod>{{ date('Y-m-d', filemtime($file)) }}</lastmod>@endif
        <changefreq>{{ $page['freq'] }}</changefreq>
        <priority>{{ $page['priority'] }}</priority>
    </url>
@endforeach
</urlset>
