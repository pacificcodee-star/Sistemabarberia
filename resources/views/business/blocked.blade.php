<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title>Acceso suspendido · {{ config('business.platform.name', 'Turniqo') }}</title>
    @include('partials.favicon')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; min-height: 100dvh; display: grid; place-items: center; background: #f6f7f9; padding: 1.25rem; }
        .card { max-inline-size: 620px; border: 0; border-radius: 18px; box-shadow: 0 16px 44px rgba(20, 40, 61, .1); }
        .field { display: flex; flex-direction: column; gap: .3rem; margin-block-end: 1rem; }
        .field :is(input, select, textarea, button) { font-size: max(1rem, 1em); min-block-size: 48px; }
        :where(a, button, select, textarea, input):focus-visible { outline: 3px solid #0b57d0; outline-offset: 2px; }
        @media (pointer: coarse) { :where(a, .btn, select, textarea, input) { min-block-size: 52px; } }
    </style>
</head>
<body>
    <main class="card p-4 p-md-5" id="contenido" tabindex="-1">
        <span class="d-inline-flex rounded-circle bg-danger-subtle text-danger p-3 mb-3" aria-hidden="true">
            <i class="bi bi-lock-fill fs-4"></i>
        </span>
        <h1 class="h3 mb-2">Este negocio está suspendido</h1>
        <p class="text-secondary mb-3">
            El acceso a <strong>{{ $business->name }}</strong> está deshabilitado porque la membresía venció o fue desactivada.
            El equipo no puede iniciar sesión y los clientes no pueden pedir citas ni turnos hasta que se renueve.
        </p>

        <section aria-labelledby="contacto-title" class="border rounded-3 p-3 mb-4">
            <h2 id="contacto-title" class="h6 mb-2">Escríbele a {{ $support['company'] }}</h2>
            <p class="small mb-2">Indica el nombre del negocio y el tipo de consulta para que puedan ayudarte.</p>

            <form id="contacto-form" method="GET" action="https://wa.me/{{ preg_replace('/\D+/', '', (string) $support['whatsapp']) }}" target="_blank" rel="noopener" aria-labelledby="contacto-title"
                  data-business="{{ $business->name }}" data-support="{{ $support['company'] }}">
                <div class="field">
                    <label for="tipo-consulta">Tipo de consulta</label>
                    <select id="tipo-consulta" name="tipo" class="form-select" required aria-invalid="false">
                        @foreach($support['query_types'] as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="detalle">Detalle (opcional)</label>
                    <textarea id="detalle" name="detalle" class="form-control" rows="3" maxlength="500"
                              placeholder="Cuéntanos qué necesitas"></textarea>
                </div>
                <input type="hidden" name="text" id="mensaje-whatsapp"
                       value="Hola {{ $support['company'] }}, necesito ayuda con {{ $business->name }}.">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-whatsapp me-2" aria-hidden="true"></i> Abrir WhatsApp
                </button>
            </form>
        </section>

        <p class="mb-0 small">
            También puedes escribir a
            <a href="mailto:{{ $support['email'] }}?subject={{ rawurlencode('Consulta sobre '.$business->name) }}">{{ $support['email'] }}</a>.
            <a href="{{ route('pacificode.promo') }}" class="d-block mt-3">Volver al inicio</a>
        </p>
    </main>

    <script src="{{ asset('js/business-blocked.js') }}" defer></script>
</body>
</html>
