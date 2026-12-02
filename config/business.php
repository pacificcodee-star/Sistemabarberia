<?php

/*
 |--------------------------------------------------------------------------
 | Multi-negocio y soporte de Turniqo
 |--------------------------------------------------------------------------
 | El usuario root crea negocios desde su panel. Cada negocio tiene URL propia,
 | QR associado, membresía por días y datos aislados del resto.
 */

return [
    'default_slug' => env('BUSINESS_DEFAULT_SLUG', 'principal'),

    // Acceso al panel root: por defecto root / root, configurable por entorno.
    'root' => [
        'email' => env('ROOT_EMAIL', 'root'),
        'password' => env('ROOT_PASSWORD', 'root'),
    ],

    // Marca del sistema que se ofrece a las barberías.
    'platform' => [
        'name' => env('TURNIQO_NAME', 'Turniqo'),
        'tagline' => env('TURNIQO_TAGLINE', 'Gestión inteligente de turnos'),
    ],

    // No se pueden registrar negocios con estos slugs: son páginas fijas del sitio.
    'reserved_slugs' => [
        'acceso-suspendido', 'appointments', 'aviso-legal', 'barberos', 'cash',
        'commissions', 'contacto', 'contenido', 'cookies', 'dashboard', 'disponibilidad',
        'encuesta', 'encuestas', 'errores-cliente', 'expenses', 'facturas', 'health',
        'home-slides', 'inicio', 'insumos', 'legal', 'login', 'logout', 'mis-servicios',
        'n', 'nomina', 'notificaciones', 'nosotros', 'politica-de-privacidad', 'pos', 'push', 'recuperar-contrasena',
        'reports', 'resenas', 'reservar', 'restablecer-contrasena', 'reviews', 'robots.txt',
        'root', 'sales', 'salud', 'seguimiento', 'servicios', 'sesion', 'sistema', 'site-settings',
        'sitemap.xml', 'staff', 'supplies', 'surveys', 'turns', 'webhook', 'whatsapp',
    ],

    'membership_types' => [
        'basica' => 'Básica',
        'profesional' => 'Profesional',
        'premium' => 'Premium',
    ],

    /*
     * Catálogo maestro de módulos. El root marca cuáles entran en cada membresía;
     * el panel y las rutas leen los módulos guardados en la membresía del negocio.
     */
    'modules' => [
        'reservas' => [
            'label' => 'Reservas en línea',
            'description' => 'Agenda, disponibilidad y cola de atención.',
            'icon' => 'bi-calendar2-check',
            'routes' => ['appointments.*', 'turns.*', 'availability.*', 'reservar.*'],
        ],
        'catalogo' => [
            'label' => 'Servicios',
            'description' => 'Catálogo de servicios, precios y duraciones.',
            'icon' => 'bi-scissors',
            'routes' => ['services.*', 'featured-cuts.*', 'site-settings.*'],
        ],
        'ventas' => [
            'label' => 'Ventas y caja',
            'description' => 'Punto de venta, ingresos y sesiones de caja.',
            'icon' => 'bi-cash-coin',
            'routes' => ['sales.*', 'pos.*', 'cash.*', 'sales.receipt', 'sales.items.return'],
        ],
        'barberos' => [
            'label' => 'Equipo',
            'description' => 'Barberos, perfiles, horarios y comisiones.',
            'icon' => 'bi-people',
            'routes' => ['barbers.*', 'commissions.*', 'staff.*'],
        ],
        'whatsapp' => [
            'label' => 'WhatsApp',
            'description' => 'Bot, bandeja de chats y recordatorios.',
            'icon' => 'bi-whatsapp',
            'routes' => ['whatsapp.*', 'webhook.*'],
        ],
        'encuestas' => [
            'label' => 'Reseñas',
            'description' => 'Encuestas, invitaciones y reseñas publicadas.',
            'icon' => 'bi-star',
            'routes' => ['surveys.*', 'reviews.*', 'resenas.*'],
        ],
        'finanzas' => [
            'label' => 'Finanzas',
            'description' => 'Gastos, proveedores y nómina.',
            'icon' => 'bi-wallet2',
            'routes' => ['expenses.*', 'supplies.*', 'payroll.*'],
        ],
        'inventario' => [
            'label' => 'Inventario',
            'description' => 'Productos, entradas y control de stock.',
            'icon' => 'bi-box-seam',
            'routes' => ['inventory.*', 'pos-products.*'],
        ],
        'reportes' => [
            'label' => 'Reportes',
            'description' => 'Indicadores del negocio y exportaciones.',
            'icon' => 'bi-graph-up',
            'routes' => ['reports.*', 'invoices.*'],
        ],
        'historial' => [
            'label' => 'Historial del cliente',
            'description' => 'Citas, turnos y compras verificadas por WhatsApp.',
            'icon' => 'bi-clock-history',
            'routes' => ['my-services.*'],
        ],
    ],

    'default_plan_modules' => [
        'basica' => ['reservas', 'catalogo', 'ventas'],
        'profesional' => ['reservas', 'catalogo', 'ventas', 'barberos', 'whatsapp', 'encuestas'],
        'premium' => ['reservas', 'catalogo', 'ventas', 'barberos', 'whatsapp', 'encuestas', 'finanzas', 'inventario', 'reportes', 'historial'],
    ],

    // Tablas con datos de un negocio. Todas llevan business_id y el scope global
    // las aísla automáticamente según el negocio en contexto.
    'tenant_tables' => [
        'users',
        'services',
        'appointments',
        'turns',
        'sales',
        'sale_items',
        'cash_sessions',
        'expenses',
        'commission_payments',
        'supplies',
        'supply_deliveries',
        'barber_unavailabilities',
        'pos_products',
        'site_settings',
        'reviews',
        'home_slides',
        'featured_cuts',
        'survey_sessions',
        'survey_questions',
        'survey_invitations',
        'survey_answers',
        'whatsapp_conversations',
        'whatsapp_messages',
        'client_notifications',
        'staff_notifications',
        'consent_records',
        'reservation_status_events',
        'guest_visitors',
        'guest_credentials',
        'guest_verification_codes',
        'client_service_accesses',
        'turn_sequences',
    ],

    'support' => [
        'company' => 'Turniqo',
        // Se aceptan las variables antiguas para no romper instalaciones ya desplegadas.
        'whatsapp' => env('TURNIQO_WHATSAPP', env('PACIFICODE_WHATSAPP', '573001234567')),
        'whatsapp_label' => env('TURNIQO_WHATSAPP_LABEL', env('PACIFICODE_WHATSAPP_LABEL', '+57 300 123 4567')),
        'email' => env('TURNIQO_EMAIL', env('PACIFICODE_EMAIL', 'soporte@turniqo.com')),
        'query_types' => [
            'renovacion' => 'Renovar la membresía',
            'acceso' => 'No puedo iniciar sesión',
            'datos' => 'Actualizar los datos del negocio',
            'otro' => 'Otra consulta',
        ],
    ],
];
