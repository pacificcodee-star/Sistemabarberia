@extends('root.layout')

@section('title', $editing ? 'Editar negocio' : 'Registrar negocio')

@section('actions')
    <a href="{{ route('root.dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a negocios
    </a>
@endsection

@section('content')
    @php
        $days = \App\Models\SiteSetting::DAYS;
        $value = fn (string $key, string $default = '') => old($key, $business->data[$key] ?? $default);
    @endphp

    <p class="page-intro">La URL y el QR se generan con estos datos. Cada negocio tendrá su propio catálogo, barberos, citas y turnos.</p>

    <form method="POST" action="{{ $editing ? route('root.businesses.update', $business) : route('root.businesses.store') }}"
          class="card" aria-labelledby="business-form-title" data-validate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif
        <div class="card-header">
            <span><i class="bi bi-shop" aria-hidden="true"></i></span>
            <h2 id="business-form-title">Datos de {{ $editing ? $business->name : 'la membresía y el negocio' }}</h2>
        </div>
        <div class="card-body">
            <section class="form-section">
                <h3 class="form-section-title">Datos del negocio</h3>
                <p class="form-section-hint">Así aparecerá el negocio en su enlace público y en su QR.</p>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="form-label">Nombre del negocio</label>
                        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $business->name) }}"
                               maxlength="160" autocomplete="organization" required aria-invalid="false">
                    </div>
                    <div class="col-md-4">
                        <label for="slug" class="form-label">URL pública</label>
                        <div class="input-group">
                            <span class="input-group-text" id="slug-prefix">/</span>
                            <input id="slug" name="slug" type="text" class="form-control" value="{{ old('slug', $business->slug) }}"
                                   maxlength="160" pattern="[a-z0-9]+(-[a-z0-9]+)*" aria-describedby="slug-hint" required aria-invalid="false">
                        </div>
                        <span id="slug-hint" class="form-text">Solo minúsculas, números y guiones; no puede ser una página del sitio. No la cambies si ya repartiste el QR.</span>
                    </div>
                    <div class="col-md-8">
                        <label for="address" class="form-label">Dirección</label>
                        <input id="address" name="address" type="text" class="form-control" value="{{ $value('address') }}"
                               maxlength="200" autocomplete="street-address" required aria-invalid="false">
                    </div>
                    <div class="col-md-4">
                        <label for="city" class="form-label">Ciudad</label>
                        <input id="city" name="city" type="text" class="form-control" value="{{ $value('city') }}"
                               maxlength="120" autocomplete="address-level2" required aria-invalid="false">
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3 class="form-section-title">Contacto y horarios</h3>
                <p class="form-section-hint">El WhatsApp debe incluir el indicativo, por ejemplo 573001234567.</p>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="phone" class="form-label">Teléfono</label>
                        <input id="phone" name="phone" type="tel" class="form-control" value="{{ $value('phone') }}"
                               maxlength="40" autocomplete="tel" required aria-invalid="false">
                    </div>
                    <div class="col-md-4">
                        <label for="whatsapp" class="form-label">WhatsApp del negocio</label>
                        <input id="whatsapp" name="whatsapp" type="text" class="form-control" value="{{ $value('whatsapp') }}"
                               inputmode="numeric" pattern="[0-9]{10,15}" maxlength="15" aria-describedby="whatsapp-hint" required aria-invalid="false">
                        <span id="whatsapp-hint" class="form-text">Solo números con indicativo.</span>
                    </div>
                    <div class="col-md-4">
                        <label for="email" class="form-label">Correo del negocio</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ $value('email') }}"
                               maxlength="160" autocomplete="email" required aria-invalid="false">
                    </div>
                    @foreach($days as $key => $label)
                        <div class="col-md-4">
                            <label for="hours-{{ $key }}" class="form-label">{{ $label[0] }}</label>
                            <input id="hours-{{ $key }}" name="hours_{{ $key }}" type="text" class="form-control"
                                   value="{{ $value('hours_'.$key, '9:00 - 19:00') }}" maxlength="80" required aria-invalid="false">
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="form-section">
                <h3 class="form-section-title">Membresía</h3>
                <p class="form-section-hint">Al guardar se activan únicamente los módulos incluidos en el plan elegido.</p>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="membership_type" class="form-label">Tipo de membresía</label>
                        <select id="membership_type" name="membership_type" class="form-select" required aria-invalid="false">
                            @foreach($plans as $plan)
                                <option value="{{ $plan->key }}" data-days="{{ $plan->duration_days }}" @selected(old('membership_type', $business->membership_type) === $plan->key)>{{ $plan->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="membership_days" class="form-label">Días de vigencia</label>
                        <input id="membership_days" name="membership_days" type="number" min="1" max="3650" class="form-control"
                               value="{{ old('membership_days', $business->membership_days ?? 30) }}" inputmode="numeric" required aria-invalid="false">
                    </div>
                    <div class="col-md-4">
                        <label for="notes" class="form-label">Notas internas</label>
                        <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="1000" aria-invalid="false">{{ old('notes', $business->notes) }}</textarea>
                    </div>
                </div>
                <div class="mt-3">
                    <p class="form-text mb-2">Módulos que se activan con la membresía elegida:</p>
                    <div id="plan-modules" class="d-flex flex-wrap gap-2">
                        @foreach(($plans->firstWhere('key', old('membership_type', $business->membership_type))?->moduleKeys() ?? $business->activeModules()) as $module)
                            <span class="badge-soft brand">{{ $modulesCatalog[$module]['label'] ?? $module }}</span>
                        @endforeach
                    </div>
                </div>
                @if($editing)
                    <p class="form-text mt-3 mb-0">Vigencia actual: {{ $business->expires_at?->format('d/m/Y') ?? 'sin fecha' }}.
                        Para extenderla usa «Renovar» en el listado.</p>
                @endif
            </section>

            @unless($editing)
                <section class="form-section">
                    <h3 class="form-section-title">Administrador del negocio</h3>
                    <p class="form-section-hint">Estas credenciales son privadas para este negocio.</p>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="admin_name" class="form-label">Nombre</label>
                            <input id="admin_name" name="admin_name" type="text" class="form-control" value="{{ old('admin_name') }}"
                                   maxlength="120" autocomplete="name" required aria-invalid="false">
                        </div>
                        <div class="col-md-4">
                            <label for="admin_email" class="form-label">Correo de acceso</label>
                            <input id="admin_email" name="admin_email" type="email" class="form-control" value="{{ old('admin_email') }}"
                                   maxlength="160" autocomplete="email" required aria-invalid="false">
                        </div>
                        <div class="col-md-4">
                            <label for="admin_password" class="form-label">Contraseña</label>
                            <input id="admin_password" name="admin_password" type="password" class="form-control"
                                   autocomplete="new-password" minlength="8" required aria-invalid="false">
                        </div>
                    </div>
                </section>
            @endunless
        </div>
        <div class="card-footer form-actions">
            <a href="{{ route('root.dashboard') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-gold">
                <i class="bi bi-check2-circle" aria-hidden="true"></i> {{ $editing ? 'Guardar cambios' : 'Crear negocio' }}
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const select = document.getElementById('membership_type');
        const days = document.getElementById('membership_days');
        const badges = document.getElementById('plan-modules');
        const plans = {!! $plans->mapWithKeys(fn ($plan) => [$plan->key => ['days' => $plan->duration_days, 'modules' => collect($plan->moduleKeys())->map(fn ($key) => $modulesCatalog[$key]['label'] ?? $key)->all()]])->toJson(JSON_UNESCAPED_UNICODE) !!};
        const render = () => {
            const plan = plans[select.value];
            if (! plan) return;
            if (days.dataset.touched !== '1') days.value = plan.days;
            badges.replaceChildren(...plan.modules.map(label => {
                const badge = document.createElement('span');
                badge.className = 'badge-soft brand';
                badge.textContent = label;
                return badge;
            }));
        };
        days.addEventListener('input', () => { days.dataset.touched = '1'; });
        select.addEventListener('change', render);
        render();
    });
</script>
@endpush
