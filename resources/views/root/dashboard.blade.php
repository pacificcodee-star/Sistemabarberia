@extends('root.layout')

@section('title', 'Panel general')

@section('actions')
    <div class="page-actions no-print">
        <a href="{{ route('root.memberships.create') }}" class="btn btn-outline-dark">
            <i class="bi bi-layered" aria-hidden="true"></i> Membresía
        </a>
        <a href="{{ route('root.businesses.create') }}" class="btn btn-gold">
            <i class="bi bi-plus-square" aria-hidden="true"></i> Registrar negocio
        </a>
    </div>
@endsection

@section('content')
    <p class="page-intro">Negocios registrados con enlace, QR, membresía y datos aislados. Cada negocio gestiona lo suyo; Turniqo gestiona la plataforma.</p>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card" data-tone="brand">
                <div class="icon"><i class="bi bi-shop"></i></div>
                <div class="label">Negocios registrados</div>
                <div class="value">{{ $businesses->count() }}</div>
                <div class="hint">En toda la plataforma</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" data-tone="emerald">
                <div class="icon"><i class="bi bi-check2-circle"></i></div>
                <div class="label">Activos</div>
                <div class="value">{{ $activeCount }}</div>
                <div class="hint">Con acceso al panel</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" data-tone="amber">
                <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="label">Por vencer</div>
                <div class="value">{{ $expiringCount }}</div>
                <div class="hint">En los próximos 7 días</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" data-tone="violet">
                <div class="icon"><i class="bi bi-people"></i></div>
                <div class="label">Usuarios de negocios</div>
                <div class="value">{{ $usersCount }}</div>
                <div class="hint">Administradores y equipos</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-bar-chart-line"></i> Altas de negocios</span>
                    <span class="badge-soft gold">Últimos 7 días</span>
                </div>
                <div class="card-body">
                    <div class="chart-box"><canvas id="growthChart" role="img" aria-label="Negocios registrados en los últimos siete días"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-pie-chart"></i> Negocios por membresía</div>
                <div class="card-body">
                    @if($chartPlans->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-pie-chart"></i>
                            <p class="mb-0">Todavía no hay negocios para graficar.</p>
                        </div>
                    @else
                        <div class="chart-box"><canvas id="plansChart" role="img" aria-label="Distribución de negocios por membresía"></canvas></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-hourglass-split"></i> Próximos vencimientos</span>
                    <span class="badge-soft amber">{{ $expiringCount }}</span>
                </div>
                <div class="card-body">
                    @if($expiringSoon->isEmpty())
                        <div class="empty-state py-4">
                            <i class="bi bi-check2-circle"></i>
                            <p class="mb-0">No hay membresías por vencer esta semana.</p>
                        </div>
                    @else
                        <ul class="agenda-list">
                            @foreach($expiringSoon as $business)
                                <li class="agenda-item">
                                    <span class="agenda-time">{{ $business->expires_at->format('d/m') }}</span>
                                    <div class="agenda-text">
                                        <strong>{{ $business->name }}</strong>
                                        <span>{{ $business->membershipLabel() }}</span>
                                    </div>
                                    <a href="{{ route('root.businesses.edit', $business) }}" class="btn btn-outline-dark btn-sm btn-icon" title="Renovar {{ $business->name }}" aria-label="Renovar {{ $business->name }}">
                                        <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-grid-1x2"></i> Módulos más activados</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($moduleUsage as $module)
                            <div class="col-sm-6">
                                <div class="mini-stat">
                                    <span class="mini-stat-label"><i class="bi {{ $module['icon'] }} me-1" aria-hidden="true"></i>{{ $module['label'] }}</span>
                                    <div class="mini-stat-row">
                                        <strong>{{ $module['total'] }}</strong>
                                        <span>negocio{{ $module['total'] === 1 ? '' : 's' }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="card" aria-labelledby="business-list-title">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-list-ul" aria-hidden="true"></i>
                <h2 id="business-list-title" class="h6 mb-0">Listado de negocios</h2>
            </div>
            <span class="badge-soft brand">{{ $businesses->count() }} en total</span>
        </div>
        <div class="card-body p-0">
            @if($businesses->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-shop" aria-hidden="true"></i>
                    <strong class="empty-title">Todavía no hay negocios registrados</strong>
                    <p>Crea el primero para generar su enlace y su código QR.</p>
                    <a href="{{ route('root.businesses.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg" aria-hidden="true"></i> Registrar negocio</a>
                </div>
            @else
                <div class="table-wrap">
                    <table class="table table-sm align-middle mb-0">
                        <caption class="visually-hidden">Negocios registrados con su URL, membresía y vigencia</caption>
                        <thead>
                            <tr>
                                <th scope="col">Negocio</th>
                                <th scope="col">URL y QR</th>
                                <th scope="col">Membresía</th>
                                <th scope="col">Vigencia</th>
                                <th scope="col">Equipo</th>
                                <th scope="col">Estado</th>
                                <th scope="col" class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($businesses as $business)
                                <tr>
                                    <th scope="row" data-label="Negocio">
                                        {{ $business->name }}
                                        <span class="d-block text-secondary small">{{ $business->data['city'] ?? '' }}</span>
                                    </th>
                                    <td data-label="URL y QR">
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ $business->qrUrl() }}" target="_blank" rel="noopener" aria-label="Ver QR de {{ $business->name }}">
                                                <img class="qr-thumb" src="{{ $business->qrUrl() }}" alt="QR de {{ $business->name }}" width="68" height="68" loading="lazy">
                                            </a>
                                            <a href="{{ $business->publicUrl() }}" target="_blank" rel="noopener" class="text-nowrap">/{{ $business->slug }}</a>
                                        </div>
                                    </td>
                                    <td data-label="Membresía"><span class="badge-soft brand">{{ $business->membershipLabel() }}</span></td>
                                    <td data-label="Vigencia" class="text-nowrap">
                                        {{ $business->expires_at?->format('d/m/Y') ?? 'Sin vencimiento' }}
                                        @if($business->isExpired())
                                            <span class="d-block small text-danger">Bloqueado</span>
                                        @else
                                            <span class="d-block small text-secondary">{{ $business->expires_at?->diffForHumans() }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Equipo" class="text-nowrap"><i class="bi bi-people me-1 text-secondary" aria-hidden="true"></i>{{ $business->users_count }}</td>
                                    <td data-label="Estado">
                                        <span class="badge {{ $business->isAvailable() ? 'text-bg-success' : 'text-bg-danger' }}">
                                            <i class="bi {{ $business->isAvailable() ? 'bi-unlock' : 'bi-lock' }}" aria-hidden="true"></i>
                                            {{ $business->isAvailable() ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td data-label="Acciones" class="text-end">
                                        <div class="row-actions d-flex justify-content-end">
                                            <a class="btn btn-gold btn-sm" href="{{ route('root.businesses.edit', $business) }}" title="Editar {{ $business->name }}">
                                                <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                                            </a>
                                            <form method="POST" action="{{ route('root.businesses.renew', $business) }}" class="d-flex gap-1 align-items-center">
                                                @csrf
                                                <label class="visually-hidden" for="days-{{ $business->id }}">Días a renovar para {{ $business->name }}</label>
                                                <input id="days-{{ $business->id }}" name="days" type="number" min="1" max="3650" value="{{ $business->membershipPlan()?->duration_days ?? 30 }}" class="form-control form-control-sm" style="inline-size: 5.5rem;" inputmode="numeric" aria-invalid="false" title="Días a renovar">
                                                <button type="submit" class="btn btn-outline-success btn-sm" title="Renovar {{ $business->name }}">
                                                    <i class="bi bi-arrow-repeat" aria-hidden="true"></i> Renovar
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('root.businesses.toggle', $business) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="{{ $business->active ? 'Desactivar' : 'Activar' }} {{ $business->name }}">
                                                    <i class="bi {{ $business->active ? 'bi-lock' : 'bi-unlock' }}" aria-hidden="true"></i>
                                                    {{ $business->active ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (() => {
        const growth = document.getElementById('growthChart');
        if (growth) {
            new Chart(growth, {
                type: 'line',
                data: {
                    labels: @json($chartGrowth->pluck('label')),
                    datasets: [{
                        label: 'Negocios',
                        data: @json($chartGrowth->pluck('total')),
                        borderColor: panelTone(),
                        backgroundColor: panelTone(.10),
                        borderWidth: 2.5,
                        fill: true,
                        tension: .35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: panelTone(),
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        const plans = document.getElementById('plansChart');
        if (plans) {
            const root = getComputedStyle(document.documentElement);
            const colors = ['--c-brand', '--c-blue', '--c-amber', '--c-emerald', '--c-violet', '--c-slate']
                .map((name) => root.getPropertyValue(name).trim() || '#b32533');
            new Chart(plans, {
                type: 'doughnut',
                data: {
                    labels: @json($chartPlans->pluck('label')),
                    datasets: [{
                        label: 'Negocios',
                        data: @json($chartPlans->pluck('total')),
                        backgroundColor: colors,
                        borderColor: getComputedStyle(document.body).getPropertyValue('--ui-surface').trim() || '#fff',
                        borderWidth: 3,
                        hoverOffset: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } }
                    }
                }
            });
        }
    })();
</script>
@endpush
