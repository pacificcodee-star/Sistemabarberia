<?php

namespace App\Models\Concerns;

use App\Support\BusinessContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Se aplica a todo modelo cuyo tipo de dato pertenece a un negocio.
 * Asigna el negocio en contexto al crear y filtra todas las consultas.
 */
trait BelongsToBusiness
{
    protected static function bootBelongsToBusiness(): void
    {
        static::addGlobalScope(new BusinessScope());

        static::creating(function (Model $model): void {
            if (BusinessContext::isBypassed() || ! empty($model->business_id)) {
                return;
            }
            if (! in_array($model->getTable(), (array) config('business.tenant_tables', []), true)) {
                return;
            }

            $model->setAttribute('business_id', BusinessContext::id());
        });
    }

    public function scopeWithoutBusiness(Builder $query): Builder
    {
        return $query->withoutGlobalScope(BusinessScope::class);
    }
}
