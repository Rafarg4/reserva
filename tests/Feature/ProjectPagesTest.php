<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_la_cumbre_page(): void
    {
        $this->get(route('la-cumbre'))
            ->assertOk()
            ->assertSee('La Cumbre')
            ->assertSee('Beneficios para socios')
            ->assertSee('Descuentos exclusivos')
            ->assertSee('/img/la-cumbre/galeria/hotel-20.jpg')
            ->assertSee('/video/la-cumbre-hotel.mp4')
            ->assertSee(route('country-club'), false)
            ->assertSee('Formulario para consultas');
    }

    public function test_parque_acuatico_page(): void
    {
        $this->get(route('parque-acuatico'))
            ->assertOk()
            ->assertSee('Parque Acuático')
            ->assertSee('32 ha')
            ->assertSee('de extensión')
            ->assertSee('Un parque en plena naturaleza')
            ->assertSee('/img/parque-acuatico/galeria/parque-7.jpg')
            ->assertSee('Pasaporte vitalicio para tu familia');
    }

    public function test_old_ecopark_url_redirects(): void
    {
        $this->get('/ecopark')->assertRedirect('/parque-acuatico')->assertStatus(301);
    }

    public function test_menu_and_home_link_to_all_pages(): void
    {
        $this->get('/')
            ->assertSee(route('la-cumbre'), false)
            ->assertSee(route('parque-acuatico'), false)
            ->assertSee('Conocer el hotel')
            ->assertSee('Conocer el parque');
    }

    public function test_pages_are_editable(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('la-cumbre', ['editar' => 1]))
            ->assertOk()
            ->assertSee('data-edit="lc.galeria" data-type="gallery"', false)
            ->assertSee('data-edit="lc.beneficios_lista"', false)
            ->assertSee('data-edit-link="lc.cta_enlace"', false);

        $this->actingAs($user)->get(route('parque-acuatico', ['editar' => 1]))
            ->assertOk()
            ->assertSee('data-edit="pa.datos"', false)
            ->assertSee('data-edit="pa.portada_imagen"', false);

        foreach (['la_cumbre_portada', 'la_cumbre_contenido', 'parque_acuatico_portada', 'parque_acuatico_contenido'] as $section) {
            $this->actingAs($user)->get(route('admin.contents.edit', $section))->assertOk();
        }
    }
}
