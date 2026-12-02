<?php

namespace App\Models\Concerns;

use App\Support\BusinessContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/** Aísla las filas de cada negocio. Si no hay negocio en contexto, no filtra: falla cerrado. */
class BusinessScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (BusinessContext::isBypassed()) {
            return;
        }

        if (! in_array($model->getTable(), (array) config('business.tenant_tables', []), true)) {
            return;
        }

        $id = BusinessContext::id();
        if ($id === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($model->qualifyColumn('business_id'), $id);
    }

    public function extend(Builder $builder): void
    {
        $builder->macro('withoutBusiness', function (Builder $builder) {
            return $builder->withoutGlobalScope(static::class);
        });
    }
}
