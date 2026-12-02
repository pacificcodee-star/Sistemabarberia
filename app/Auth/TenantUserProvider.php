<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;

/**
 * La sesión y la recuperación de contraseña buscan al usuario por id/correo antes de que exista
 * contexto de negocio (el root no pertenece a ninguno). Por eso estas consultas van sin el scope
 * automático; el controlador de login y el middleware deciden después qué negocio le corresponde.
 */
class TenantUserProvider extends EloquentUserProvider
{
    protected function newModelQuery($model = null)
    {
        return parent::newModelQuery($model)->withoutGlobalScopes();
    }
}
