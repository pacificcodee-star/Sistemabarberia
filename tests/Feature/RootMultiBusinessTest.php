<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Service;
use App\Models\User;
use App\Support\BusinessContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RootMultiBusinessTest extends TestCase
{
    use RefreshDatabase;

    private function root(): User
    {
        $root = BusinessContext::bypass(fn () => User::withoutGlobalScopes()->where('role', 'root')->first());
        if ($root === null) {
            $this->artisan('root:create', [
                '--name' => 'Root Principal',
                '--email' => 'root@turniqo.test',
                '--password' => 'clave-root-123',
            ])->assertSuccessful();
            $root = BusinessContext::bypass(fn () => User::withoutGlobalScopes()->where('role', 'root')->firstOrFail());
        }

        return $root;
    }

    private function payload(string $slug, string $name): array
    {
        $hours = [];
        foreach (array_keys(\App\Models\SiteSetting::DAYS) as $day) {
            $hours['hours_'.$day] = '09:00 - 19:00';
        }

        return array_merge([
            'name' => $name,
            'slug' => $slug,
            'address' => 'Calle 10 # 20-30',
            'city' => 'Bogotá',
            'phone' => '+57 300 111 2233',
            'email' => "contacto@{$slug}.test",
            'whatsapp' => '573001112233',
            'membership_type' => 'profesional',
            'membership_days' => 30,
            'notes' => 'Negocio de prueba',
            'admin_name' => 'Admin '.$name,
            'admin_email' => "admin@{$slug}.test",
            'admin_password' => 'clave-segura-123',
        ], $hours);
    }

    private function createBusiness(string $slug, string $name): Business
    {
        return BusinessContext::bypass(fn () => Business::where('slug', $slug)->firstOrFail());
    }

    public function test_root_se_crea_por_comando_y_ingresa_a_su_panel(): void
    {
        $this->artisan('root:create', [
            '--name' => 'Root Principal',
            '--email' => 'root@turniqo.test',
            '--password' => 'clave-root-123',
        ])->assertSuccessful();

        $root = $this->root();
        $this->assertNull($root->business_id);
        $this->assertTrue($root->isRoot());

        $this->post('/login', ['email' => 'root@turniqo.test', 'password' => 'clave-root-123'])
            ->assertRedirect(route('root.dashboard'));
        $this->get('/root')->assertOk()->assertSee('Negocios registrados');
        $this->get('/dashboard')->assertRedirect(route('root.dashboard'));
    }

    public function test_el_root_ingresa_con_usuario_y_contrasena_root(): void
    {
        $this->artisan('root:create')->assertSuccessful();

        $root = $this->root();
        $this->assertSame('root', $root->email);
        $this->assertTrue(password_verify('root', $root->password));

        $this->post('/login', ['email' => 'root', 'password' => 'root'])
            ->assertRedirect(route('root.dashboard'));
        $this->get('/root')->assertOk()->assertSee('Negocios registrados');
    }

    public function test_el_panel_root_usa_el_mismo_diseno_y_colores_del_panel_del_negocio(): void
    {
        $this->actingAs($this->root())->get('/root')
            ->assertOk()
            ->assertSee('css/admin-ui.css', false)
            ->assertSee('data-tone="brand"', false)
            ->assertSee('class="app-shell"', false)
            ->assertSee('id="sidebar"', false)
            ->assertSee('class="main-content" id="root-content"', false)
            ->assertSee('button-change-theme', false)
            ->assertSee('bi bi-box-arrow-right', false)
            ->assertSee('images/turniqo-icon.svg', false)
            ->assertDontSee('icons/favicon-32.png', false)
            ->assertSee('growthChart', false)
            ->assertSee('plansChart', false)
            ->assertSee('bi bi-bar-chart-line', false)
            ->assertSee('bi bi-pie-chart', false)
            ->assertDontSee('--root-blue')
            ->assertDontSee('root-topbar');
    }

    public function test_root_registra_negocio_con_url_qr_membresia_y_administrador(): void
    {
        $root = $this->root();
        $this->actingAs($root)->post('/root/negocios', $this->payload('barberia-centro', 'Barbería Centro'))
            ->assertRedirect(route('root.dashboard'));

        $business = $this->createBusiness('barberia-centro', 'Barbería Centro');
        $this->assertSame('barberia-centro', $business->slug);
        $this->assertSame('profesional', $business->membership_type);
        $this->assertTrue($business->expires_at->gt(now()->addDays(29)));
        $this->assertSame('Bogotá', $business->data['city']);
        $this->assertSame(url('/barberia-centro'), $business->publicUrl());

        $admin = BusinessContext::bypass(fn () => User::where('business_id', $business->id)->firstOrFail());
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(password_verify('clave-segura-123', $admin->password));

        $this->get($business->qrUrl())->assertOk()->assertHeader('Content-Type', 'image/svg+xml; charset=UTF-8');
        $this->get($business->publicUrl())->assertRedirect(route('public.booking'))->assertSessionHas('business_id', $business->id);

        $this->post('/login', ['email' => $admin->email, 'password' => 'clave-segura-123'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_root_no_puede_registrar_un_slug_reservado_por_el_sitio(): void
    {
        $this->actingAs($this->root())->post('/root/negocios', $this->payload('inicio', 'Página de inicio'))
            ->assertSessionHasErrors(['slug']);
    }

    public function test_los_datos_de_cada_negocio_estan_aislados(): void
    {
        $root = $this->root();
        $this->actingAs($root)->post('/root/negocios', $this->payload('negocio-uno', 'Negocio Uno'));
        $this->actingAs($root)->post('/root/negocios', $this->payload('negocio-dos', 'Negocio Dos'));

        $one = $this->createBusiness('negocio-uno', 'Negocio Uno');
        $two = $this->createBusiness('negocio-dos', 'Negocio Dos');

        BusinessContext::using($one, fn () => Service::create([
            'name' => 'Corte Uno', 'price' => 100, 'duration_minutes' => 30, 'active' => true,
        ]));
        BusinessContext::using($two, fn () => Service::create([
            'name' => 'Corte Dos', 'price' => 200, 'duration_minutes' => 30, 'active' => true,
        ]));

        $this->assertSame(['Corte Uno'], BusinessContext::using($one, fn () => Service::pluck('name')->all()));
        $this->assertSame(['Corte Dos'], BusinessContext::using($two, fn () => Service::pluck('name')->all()));
        $this->assertSame(2, BusinessContext::bypass(fn () => Service::count()));
    }

    public function test_renovacion_devuelve_el_acceso_y_el_estado_puede_desactivarse(): void
    {
        $root = $this->root();
        $this->actingAs($root)->post('/root/negocios', $this->payload('negocio-vence', 'Negocio Vence'));
        $business = $this->createBusiness('negocio-vence', 'Negocio Vence');

        BusinessContext::bypass(function () use ($business): void {
            $business->forceFill(['expires_at' => now()->subDay()])->save();
        });
        $this->assertTrue($business->isExpired());

        $this->actingAs($root)->post(route('root.businesses.renew', $business), ['days' => 15])
            ->assertRedirect(route('root.dashboard'));
        $this->assertFalse($business->fresh()->isExpired());
        $this->assertTrue($business->fresh()->expires_at->gt(now()->addDays(14)));

        $this->post(route('root.businesses.toggle', $business))->assertRedirect(route('root.dashboard'));
        $this->assertTrue($business->fresh()->isExpired());
        $this->get('/acceso-suspendido/'.$business->slug)->assertOk()->assertSee('Turniqo');
    }

    public function test_negocio_vencido_bloquea_login_reservas_y_muestra_contacto(): void
    {
        $root = $this->root();
        $this->actingAs($root)->post('/root/negocios', $this->payload('negocio-inactivo', 'Negocio Inactivo'));
        $business = $this->createBusiness('negocio-inactivo', 'Negocio Inactivo');
        BusinessContext::bypass(function () use ($business): void {
            $business->forceFill(['expires_at' => now()->subMinute()])->save();
        });
        $admin = BusinessContext::bypass(fn () => User::where('business_id', $business->id)->firstOrFail());
        $this->post('/logout');

        $this->post('/login', ['email' => $admin->email, 'password' => 'clave-segura-123'])
            ->assertRedirect(route('business.blocked', $business->slug));

        $this->get(route('business.blocked', $business->slug))
            ->assertOk()
            ->assertSee('suspendido')
            ->assertSee('Turniqo')
            ->assertSee('soporte@turniqo.com')
            ->assertSee('Renovar la membresía')
            ->assertSee('https://wa.me/573001234567', false);

        $this->withSession(['business_id' => $business->id])
            ->get('/reservar')
            ->assertRedirect(route('business.blocked', $business->slug));

        $this->withSession(['business_id' => $business->id])
            ->getJson('/reservar/horarios?date='.now()->addDay()->toDateString())
            ->assertForbidden()
            ->assertJsonPath('business', $business->name)
            ->assertJsonPath('support.company', 'Turniqo');
    }

    public function test_un_administrador_no_puede_entrar_al_panel_root(): void
    {
        $this->actingAs($this->root())->post('/root/negocios', $this->payload('negocio-admin', 'Negocio Admin'));
        $business = $this->createBusiness('negocio-admin', 'Negocio Admin');
        $admin = BusinessContext::bypass(fn () => User::where('business_id', $business->id)->firstOrFail());

        $this->actingAs($admin)->get('/root')->assertForbidden();
    }
}
