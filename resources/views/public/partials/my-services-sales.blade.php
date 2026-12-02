@if($sales->isNotEmpty())
    <section class="service-group" aria-labelledby="service-group-history-sales">
        <h2 id="service-group-history-sales">Servicios adquiridos <span class="msv-count">{{ $sales->count() }}</span></h2>
        <div class="msv-grid">
            @foreach($sales as $sale)
                <article class="msv-card is-history">
                    <div class="msv-top">
                        <p class="msv-flag"><i class="bi bi-receipt" aria-hidden="true"></i> Venta #{{ $sale->id }}</p>
                        <span class="msv-status tone-green">{{ $sale->paymentLabel() }}</span>
                    </div>
                    <div class="msv-main">
                        <div class="msv-when is-turn" aria-hidden="true">
                            <span>Compra</span>
                            <strong>{{ $sale->sold_at->format('j') }}</strong>
                            <span>{{ rtrim($sale->sold_at->copy()->locale('es')->isoFormat('MMM'), '.') }}</span>
                        </div>
                        <div class="msv-body">
                            <div class="service-heading">
                                <h3>{{ $sale->items->pluck('service_name')->filter()->implode(', ') ?: 'Servicio' }}</h3>
                            </div>
                            <ul class="msv-meta">
                                <li><i class="bi bi-calendar3" aria-hidden="true"></i> {{ $sale->sold_at->copy()->locale('es')->isoFormat('dddd D [de] MMMM [de] YYYY') }}</li>
                                @if($sale->barber)
                                    <li><i class="bi bi-person" aria-hidden="true"></i> Barbero: {{ $sale->barber->name }}</li>
                                @endif
                                @if(filled($sale->client_name))
                                    <li><i class="bi bi-person-badge" aria-hidden="true"></i> Cliente: {{ $sale->client_name }}</li>
                                @endif
                                <li><i class="bi bi-cash-coin" aria-hidden="true"></i> Total: {{ format_money($sale->total) }}</li>
                            </ul>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
