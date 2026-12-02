@extends('root.layout')

@section('title', $editing ? 'Editar membresía' : 'Nueva membresía')

@section('actions')
    <a href="{{ route('root.memberships.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a membresías
    </a>
@endsection

@section('content')
    <p class="page-intro">Define los módulos que se activan al registrar un negocio con este plan.</p>

    <form method="POST" action="{{ $editing ? route('root.memberships.update', $plan) : route('root.memberships.store') }}" class="card" aria-labelledby="plan-form-title" data-validate>
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="card-header">
            <span><i class="bi bi-layered" aria-hidden="true"></i></span>
            <h2 id="plan-form-title">Datos de la membresía</h2>
        </div>
        <div class="card-body">
            <section class="form-section">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="key" class="form-label">Clave</label>
                        <input type="text" class="form-control" id="key" name="key" value="{{ old('key', $plan->key) }}" required @if($editing) readonly @endif aria-invalid="false">
                    </div>
                    <div class="col-md-4">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $plan->name) }}" required aria-invalid="false">
                    </div>
                    <div class="col-md-4">
                        <label for="tagline" class="form-label">Frase corta</label>
                        <input type="text" class="form-control" id="tagline" name="tagline" value="{{ old('tagline', $plan->tagline) }}" aria-invalid="false">
                    </div>
                    <div class="col-md-3">
                        <label for="price" class="form-label">Precio</label>
                        <input type="number" class="form-control" id="price" name="price" min="0" step="0.01" value="{{ old('price', $plan->price ?? 0) }}" required aria-invalid="false">
                    </div>
                    <div class="col-md-3">
                        <label for="price_unit" class="form-label">Unidad</label>
                        <input type="text" class="form-control" id="price_unit" name="price_unit" value="{{ old('price_unit', $plan->price_unit ?: 'mes') }}" required aria-invalid="false">
                    </div>
                    <div class="col-md-3">
                        <label for="duration_days" class="form-label">Vigencia (días)</label>
                        <input type="number" class="form-control" id="duration_days" name="duration_days" min="1" max="3650" value="{{ old('duration_days', $plan->duration_days ?: 30) }}" required aria-invalid="false">
                    </div>
                    <div class="col-md-3">
                        <label for="sort_order" class="form-label">Orden</label>
                        <input type="number" class="form-control" id="sort_order" name="sort_order" min="0" value="{{ old('sort_order', $plan->sort_order ?? 0) }}" aria-invalid="false">
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $plan->is_active ?? true))>
                            <label class="form-check-label" for="is_active">Visible en la página principal</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="featured" name="featured" value="1" @checked(old('featured', $plan->featured ?? false))>
                            <label class="form-check-label" for="featured">Plan destacado</label>
                        </div>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3 class="form-section-title">Módulos incluidos</h3>
                <p class="form-section-hint">Solo estas opciones estarán disponibles en el panel del negocio.</p>
                <div class="row g-2">
                    @foreach($modulesCatalog as $key => $module)
                        <div class="col-md-4">
                            <div class="form-check border rounded-3 p-3 h-100">
                                <input class="form-check-input" type="checkbox" id="module-{{ $key }}" name="modules[]" value="{{ $key }}"
                                       @checked(in_array($key, old('modules', $plan->moduleKeys()), true))>
                                <label class="form-check-label" for="module-{{ $key }}">
                                    <strong>{{ $module['label'] }}</strong><br>
                                    <span class="text-secondary small">{{ $module['description'] }}</span>
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="form-section">
                <label for="benefits" class="form-label h6">Beneficios (uno por línea)</label>
                <textarea class="form-control" id="benefits" name="benefits" rows="6" aria-invalid="false">{{ old('benefits', implode("\n", $plan->benefitList())) }}</textarea>
            </section>
        </div>
        <div class="card-footer form-actions">
            <a href="{{ route('root.memberships.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            <button type="submit" class="btn btn-gold">
                <i class="bi bi-check-lg" aria-hidden="true"></i> Guardar membresía
            </button>
        </div>
    </form>
@endsection
