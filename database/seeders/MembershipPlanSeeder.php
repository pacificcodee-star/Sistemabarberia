<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'key' => 'basica',
                'name' => 'Básica',
                'tagline' => 'Para abrir la agenda y empezar a cobrar',
                'price' => 0,
                'price_unit' => 'mes',
                'duration_days' => 30,
                'modules' => ['reservas', 'catalogo', 'ventas'],
                'benefits' => [
                    'Página pública con enlace propio y código QR.',
                    'Citas y turnos con recordatorios por WhatsApp.',
                    'Catálogo de servicios y registro de ventas.',
                ],
                'featured' => false,
                'sort_order' => 1,
            ],
            [
                'key' => 'profesional',
                'name' => 'Profesional',
                'tagline' => 'Para equipos que atienden todos los días',
                'price' => 0,
                'price_unit' => 'mes',
                'duration_days' => 30,
                'modules' => ['reservas', 'catalogo', 'ventas', 'barberos', 'whatsapp', 'encuestas'],
                'benefits' => [
                    'Todo lo de Básica, con perfiles y horarios por barbero.',
                    'Bandeja de WhatsApp, bot y respuestas del equipo.',
                    'Encuestas posterior al servicio y reseñas verificadas.',
                ],
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'premium',
                'name' => 'Premium',
                'tagline' => 'Para negocios que quieren el control total',
                'price' => 0,
                'price_unit' => 'mes',
                'duration_days' => 30,
                'modules' => ['reservas', 'catalogo', 'ventas', 'barberos', 'whatsapp', 'encuestas', 'finanzas', 'inventario', 'reportes', 'historial'],
                'benefits' => [
                    'Todo lo de Profesional, con comisiones y caja.',
                    'Inventario, gastos y proveedores.',
                    'Reportes, historial de clientes y soporte prioritario.',
                ],
                'featured' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            MembershipPlan::withoutGlobalScopes()->updateOrCreate(
                ['key' => $plan['key']],
                $plan + ['is_active' => true]
            );
        }
    }
}
