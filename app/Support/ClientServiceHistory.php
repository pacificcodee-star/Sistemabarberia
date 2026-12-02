<?php

namespace App\Support;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

/** Ventas del dispositivo, sin formularios de búsqueda: llegan al historial al vincular el celular. */
class ClientServiceHistory
{
    /**
     * @return Collection<int, Sale>
     */
    public function sales(Request $request): Collection
    {
        $phones = ClientServiceAccess::knownPhones($request);
        $linkedIds = ClientServiceAccess::owned($request, 'cita')->whereNotNull('sale_id')->pluck('sale_id')
            ->merge(ClientServiceAccess::owned($request, 'turno')->whereNotNull('sale_id')->pluck('sale_id'))
            ->filter()->unique()->values()->all();

        if ($phones === [] && $linkedIds === []) {
            return new Collection();
        }

        return Sale::query()->with(['barber', 'items'])
            ->where(function ($query) use ($phones, $linkedIds): void {
                if ($linkedIds !== []) {
                    $query->whereIn('id', $linkedIds);
                }
                if ($phones !== []) {
                    $query->orWhereIn('client_phone_normalized', $phones);
                }
            })
            ->orderByDesc('sold_at')->orderByDesc('id')->get();
    }
}
