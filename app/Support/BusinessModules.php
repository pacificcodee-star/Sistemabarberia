<?php

namespace App\Support;

use App\Models\Business;
use Illuminate\Support\Collection;

/** Resuelve los módulos contratados por la membresía del negocio en contexto. */
final class BusinessModules
{
    /** @return array<string, array{label: string, description: string, icon: string, routes: array<int, string>}> */
    public static function catalog(): array
    {
        return config('business.modules', []);
    }

    /** @return list<string> */
    public static function active(?Business $business = null): array
    {
        $business ??= BusinessContext::current();

        return $business?->activeModules() ?? [];
    }

    public static function has(string $module, ?Business $business = null): bool
    {
        return in_array($module, self::active($business), true);
    }

    /** @return Collection<int, array{key: string, label: string, description: string, icon: string, routes: array<int, string>}> */
    public static function available(): Collection
    {
        $active = self::active();

        return collect(self::catalog())
            ->filter(fn (array $module, string $key): bool => in_array($key, $active, true))
            ->map(fn (array $module, string $key): array => ['key' => $key] + $module);
    }

    /** Nombre del módulo que controla una ruta; null si es común a todos los planes. */
    public static function moduleForRoute(string $routeName): ?string
    {
        foreach (self::catalog() as $key => $module) {
            foreach ($module['routes'] ?? [] as $pattern) {
                if (str_is_route($routeName, $pattern)) {
                    return $key;
                }
            }
        }

        return null;
    }
}

if (! function_exists('str_is_route')) {
    /** Compara un nombre de ruta con un patrón con comodín (*). */
    function str_is_route(string $route, string $pattern): bool
    {
        if ($pattern === '*' || $pattern === $route) {
            return true;
        }

        if (! str_ends_with($pattern, '.*')) {
            return false;
        }

        return str_starts_with($route, substr($pattern, 0, -1));
    }
}
