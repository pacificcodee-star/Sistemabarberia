<?php

namespace App\Support;

use App\Models\Business;
use Closure;
use Throwable;

/**
 * Negocio activo en la petición. Las consultas de los modelos con business_id
 * se filtran automáticamente por él; el root puede abrir un ámbito explícito
 * sin filtro para administrar todos los negocios.
 */
class BusinessContext
{
    private static ?Business $current = null;

    private static bool $bypassed = false;

    public static function set(?Business $business): void
    {
        self::$current = $business;
    }

    public static function current(): ?Business
    {
        return self::$current;
    }

    public static function id(): ?int
    {
        return self::$current?->id;
    }

    public static function isBypassed(): bool
    {
        return self::$bypassed;
    }

    /** Activa o desactiva el bypass durante toda la petición (la sesión del root se resuelve antes de saber su rol). */
    public static function setBypassed(bool $bypassed): void
    {
        self::$bypassed = $bypassed;
    }

    /** Estado limpio al empezar cada petición; evita arrastrar el contexto entre peticiones en el mismo proceso. */
    public static function reset(): void
    {
        self::$current = null;
        self::$bypassed = false;
    }

    /** Id del negocio actual, con respaldo del negocio por defecto en tareas de consola. */
    public static function idOrFail(): int
    {
        $id = self::id() ?? self::resolveDefault()?->id;
        if ($id === null) {
            throw new \RuntimeException('No hay un negocio en contexto para esta operación.');
        }

        return $id;
    }

    /** Todos los negocios, sin filtro, para las tareas programadas y el panel root. */
    public static function all(): \Illuminate\Support\Collection
    {
        return self::bypass(fn () => Business::query()->orderBy('id')->get());
    }

    /** Ejecuta la callback con el negocio indicado y restaura el anterior. */
    public static function using(Business $business, Closure $callback): mixed
    {
        $previous = self::$current;
        self::$current = $business;

        try {
            return $callback($business);
        } finally {
            self::$current = $previous;
        }
    }

    /** Ejecuta la callback sin el filtro por negocio (uso exclusivo del root y tareas de sistema). */
    public static function bypass(Closure $callback): mixed
    {
        $previousBypass = self::$bypassed;
        self::$bypassed = true;

        try {
            return $callback();
        } finally {
            self::$bypassed = $previousBypass;
        }
    }

    /** Resuelve el negocio por defecto sin depender de la base de datos (instalaciones nuevas). */
    public static function resolveDefault(): ?Business
    {
        try {
            return Business::query()
                ->where('slug', config('business.default_slug', 'principal'))
                ->first()
                ?? Business::query()->orderBy('id')->first();
        } catch (Throwable) {
            return null;
        }
    }

    public static function clear(): void
    {
        self::$current = null;
        self::$bypassed = false;
    }
}
