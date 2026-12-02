<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Support\BusinessContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_landing_page_is_public_and_shows_the_business(): void
    {
        $this->get('/inicio')
            ->assertOk()
            ->assertSee('Barbería Chimbita')
            ->assertSee('Reservar cita o turno');
    }

    public function test_la_raiz_promociona_turniqo_y_cada_negocio_vive_en_su_subenlace(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Turniqo · Sistema de barbería', false)
            ->assertSee('Enlace exclusivo, código QR propio y datos completamente independientes.')
            ->assertSee('images/turniqo-logo-light.svg', false)
            ->assertSee('images/turniqo-icon.svg', false)
            ->assertDontSee('icons/favicon-32.png', false)
            ->assertSee('Hablar con Asesor')
            ->assertSee('Conocer los módulos')
            ->assertSee(route('legal.privacy'), false)
            ->assertSee('https://wa.me/573001234567', false)
            ->assertDontSee('Reservas de hoy')
            ->assertDontSee('Ver reservas de ejemplo')
            ->assertDontSee('Cada negocio, separado')
            ->assertDontSee('Pacific Code')
            ->assertDontSee('Reservar cita o turno');

        $this->get('/sistema/servicios')->assertOk()->assertSee('Reservas en línea')->assertSee('Historial del cliente');
        $this->get('/sistema/mision-vision')->assertOk()->assertSee('Misión')->assertSee('Visión');
        $this->get('/sistema/negocios')->assertNotFound()->assertDontSee('Barberías que ya usan Turniqo');
        $this->get('/sistema/contacto')->assertOk()->assertSee('Tipo de consulta')->assertDontSee('Pacific Code');
        $this->get('/sistema/no-existe')->assertNotFound();

        $business = BusinessContext::bypass(
            fn () => Business::where('slug', config('business.default_slug'))->firstOrFail()
        );

        $this->get('/'.$business->slug)->assertRedirect(route('public.booking'))
            ->assertSessionHas('business_id', $business->id);
        $this->get('/n/'.$business->slug)->assertMovedPermanently()->assertRedirect('/'.$business->slug);
        $this->get('/'.$business->slug.'/qr')->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml; charset=UTF-8');
    }

    public function test_the_about_page_shows_the_mission_and_vision(): void
    {
        $this->get('/nosotros')
            ->assertOk()
            ->assertSee('Misión')
            ->assertSee('Visión');
    }

    public function test_the_public_pages_are_available(): void
    {
        foreach (['/servicios', '/barberos', '/resenas', '/contacto', '/reservar'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_the_login_page_is_available(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('Bienvenido a Turniqo')
            ->assertSee('images/turniqo-logo-light.svg', false)
            ->assertSee('images/turniqo-icon.svg', false)
            ->assertSee('href="'.route('pacificode.promo').'"', false)
            ->assertSee('Volver al sitio')
            ->assertDontSee('icons/favicon-32.png', false)
            ->assertDontSee('Una Barberia Muy Chimbita')
            ->assertDontSee('Acceso de prueba');
    }

    public function test_the_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }
}
