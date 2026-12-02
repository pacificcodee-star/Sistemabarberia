<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\MembershipPlan;
use App\Models\Service;
use App\Models\User;
use App\Support\BusinessContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipPlansTest extends TestCase
{
    use RefreshDatabase;

    private function root(): User
    {
        $root = BusinessContext::bypass(fn () => User::withoutGlobalScopes()->where('role', 'root')->first());
        if ($root === null) {
            $this->artisan('root:create')->assertSuccessful();
            $root = BusinessContext::bypass(fn () => User::withoutGlobalScopes()->where('role', 'root')->firstOrFail());
        }

        return $root;
    }

    private function payload(string $slug, string $planKey = 'basica'): array
    {
        $hours = [];
        foreach (array_keys(\App\Models\SiteSetting::DAYS) as $day) {
            $hours['hours_'.$day] = '09:00 - 19:00';
        }

        return array_merge([
            'name' => ucfirst($slug),
            'slug' => $slug,
            'address' => 'Calle 10 # 20-30',
            'city' => 'Bogotá',
            'phone' => '+57 300 111 2233',
            'email' => "contacto@{$slug}.test",
            'whatsapp' => '573001112233',
            'membership_type' => $planKey,
            'membership_days' => 30,
            'admin_name' => 'Admin '.$slug,
            'admin_email' => "admin@{$slug}.test",
            'admin_password' => 'clave-segura-123',
        ], $hours);
    }

    public function test_las_membresias_se_muestran_en_la_pagina_principal(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Membresías', false)
            ->assertSee('Básica')
            ->assertSee('Profesional')
            ->assertSee('Premium')
            ->assertSee('Precio a convenir');

        $this->get('/sistema/membresias')->assertOk()
            ->assertSee('UN PLAN PARA CADA NEGOCIO')
            ->assertSee('Beneficios')
            ->assertSee('Reservas en línea');
    }

    public function test_el_root_registra_edita_y_elimina_membresias(): void
    {
        $root = $this->root();

        $this->actingAs($root)->get('/root/membresias')->assertOk()->assertSee('Profesional');
        $this->actingAs($root)->post('/root/membresias', [
            'key' => 'estudio',
            'name' => 'Estudio',
            'tagline' => 'Para estudiantes',
            'price' => '19900',
            'price_unit' => 'mes',
            'duration_days' => '15',
            'sort_order' => '9',
            'modules' => ['reservas', 'catalogo'],
            'benefits' => "Enlace propio\nSin costo de instalación",
            'is_active' => '1',
        ])->assertRedirect(route('root.memberships.index'));

        $plan = MembershipPlan::where('key', 'estudio')->firstOrFail();
        $this->assertSame(['reservas', 'catalogo'], $plan->moduleKeys());
        $this->assertSame(['Enlace propio', 'Sin costo de instalación'], $plan->benefitList());
        $this->assertSame('$19.900 / mes', $plan->priceLabel());

        $this->actingAs($root)->put(route('root.memberships.update', $plan), [
            'key' => 'estudio',
            'name' => 'Estudio Plus',
            'tagline' => 'Para estudiantes',
            'price' => '19900',
            'price_unit' => 'mes',
            'duration_days' => '20',
            'modules' => ['reservas'],
            'is_active' => '1',
        ])->assertRedirect(route('root.memberships.index'));
        $this->assertSame('Estudio Plus', $plan->fresh()->name);

        $this->actingAs($root)->delete(route('root.memberships.destroy', $plan))
            ->assertRedirect(route('root.memberships.index'));
        $this->assertNull(MembershipPlan::where('key', 'estudio')->first());
    }

    public function test_al_registrar_un_negocio_solo_se_activan_los_modulos_de_su_membresia(): void
    {
        $root = $this->root();
        $this->actingAs($root)->post('/root/negocios', $this->payload('barberia-basica', 'basica'))
            ->assertRedirect(route('root.dashboard'));

        $business = BusinessContext::bypass(fn () => Business::where('slug', 'barberia-basica')->firstOrFail());
        $this->assertSame(['reservas', 'catalogo', 'ventas'], $business->activeModules());
        $this->assertTrue($business->hasModule('reservas'));
        $this->assertFalse($business->hasModule('whatsapp'));
    }

    public function test_un_modulo_no_incluido_bloquea_la_ruta_del_panel(): void
    {
        $this->root();
        $this->actingAs($this->root())->post('/root/negocios', $this->payload('barberia-sin-whatsapp', 'basica'))
            ->assertRedirect(route('root.dashboard'));

        $business = $this->createBusiness('barberia-sin-whatsapp');
        $admin = BusinessContext::bypass(fn () => User::where('business_id', $business->id)->firstOrFail());
        BusinessContext::set($business);

        Service::withoutGlobalScopes()->where('business_id', $business->id)->delete();
        $this->actingAs($admin)->get('/whatsapp')->assertForbidden();
        $this->actingAs($admin)->get('/services')->assertOk();
    }

    private function createBusiness(string $slug): Business
    {
        return BusinessContext::bypass(fn () => Business::where('slug', $slug)->firstOrFail());
    }
}
