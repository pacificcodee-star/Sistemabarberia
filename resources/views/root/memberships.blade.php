@extends('root.layout')

@section('title', 'Membresías')

@section('actions')
    <a href="{{ route('root.memberships.create') }}" class="btn btn-gold">
        <i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva membresía
    </a>
@endsection

@section('content')
    <p class="page-intro">Cada plan define los módulos que se activan y lo que se ofrece en la página principal.</p>

    <div class="row g-3">
        @foreach($plans as $plan)
            <div class="col-md-6 col-xl-4">
                <article class="card h-100 d-flex flex-column">
                    <div class="card-header">
                        <span><i class="bi bi-layered" aria-hidden="true"></i></span>
                        <h2 class="h6 mb-0">{{ $plan->name }}</h2>
                        @if($plan->featured)
                            <span class="badge-soft gold ms-auto">Destacado</span>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <p class="small text-secondary mb-1">{{ $plan->priceLabel() }}</p>
                        <p class="mb-3">{{ $plan->tagline }}</p>
                        <p class="form-section-title mt-0">Módulos incluidos</p>
                        <ul class="small text-secondary mb-3">
                            @foreach($plan->moduleKeys() as $module)
                                <li>{{ $modulesCatalog[$module]['label'] ?? $module }}</li>
                            @endforeach
                        </ul>
                        <p class="small mb-3">{{ $plan->benefitList()[0] ?? '' }}</p>
                        <div class="form-actions mt-auto">
                            <form method="POST" action="{{ route('root.memberships.destroy', $plan) }}" onsubmit="return confirm('¿Eliminar esta membresía?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                            <a href="{{ route('root.memberships.edit', $plan) }}" class="btn btn-outline-secondary btn-sm">Editar</a>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
@endsection
