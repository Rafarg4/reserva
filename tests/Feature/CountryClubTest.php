<?php

namespace Tests\Feature;

use App\Models\Content;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CountryClubTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_page_renders_all_sections(): void
    {
        $this->get(route('country-club'))
            ->assertOk()
            ->assertSee('Reserva Country Club')
            ->assertSee('Jardín Japonés')
            ->assertSee('/img/country-club/club-house/club-house-15.jpg')
            ->assertSee('Zona de deportes.')
            ->assertSee('Beneficios adicionales')
            ->assertSee('/video/la-cumbre-hotel.mp4')
            ->assertSee('/docs/reglamento-country-club.pdf')
            ->assertSee('Formulario para consultas');
    }

    public function test_home_links_to_country_club(): void
    {
        $this->get('/')->assertSee(route('country-club'), false);
    }

    public function test_contact_form_returns_to_same_page(): void
    {
        $this->from(route('country-club'))
            ->post(route('contact.store'), ['name' => 'Ana', 'email' => 'ana@test.com', 'subject' => 'Lotes'])
            ->assertRedirect(route('country-club').'#contacto');
    }

    public function test_contact_redirect_ignores_external_referer(): void
    {
        $this->from('https://sitio-malicioso.com/x')
            ->post(route('contact.store'), ['name' => 'Ana', 'email' => 'ana@test.com', 'subject' => 'Lotes'])
            ->assertRedirect(route('home').'#contacto');
    }

    public function test_edit_mode_marks_galleries_and_pdf(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('country-club', ['editar' => 1]))
            ->assertOk()
            ->assertSee('data-edit="cc.jardin_galeria" data-type="gallery"', false)
            ->assertSee('data-edit="cc.reglamento_archivo" data-type="file"', false)
            ->assertSee('data-edit="cc.amenities_lista"', false);
    }

    public function test_inline_gallery_add_and_remove(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $json = $this->actingAs($user)
            ->post(route('admin.inline.gallery.add', 'cc.jardin_galeria'), [
                'files' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
            ], ['Accept' => 'application/json'])
            ->assertOk()->json();

        $this->assertCount(6, $json['gallery']);
        $uploaded = $json['gallery'][4]['path'];
        Storage::disk('public')->assertExists($uploaded);

        // Quitar una subida borra el archivo
        $this->actingAs($user)->postJson(route('admin.inline.gallery.remove', 'cc.jardin_galeria'), ['path' => $uploaded])->assertOk();
        Storage::disk('public')->assertMissing($uploaded);

        // Quitar una por defecto la saca de la lista sin tocar public/
        $this->actingAs($user)->postJson(route('admin.inline.gallery.remove', 'cc.jardin_galeria'), ['path' => '/img/country-club/jardin/jardin-1.jpg'])->assertOk();
        $this->assertCount(4, Content::where('key', 'cc.jardin_galeria')->first()->galleryPaths());
        $this->assertFileExists(public_path('img/country-club/jardin/jardin-1.jpg'));
    }

    public function test_panel_updates_gallery_and_pdf(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $gallery = Content::where('key', 'cc.jardin_galeria')->first();
        $pdf = Content::where('key', 'cc.reglamento_archivo')->first();

        $this->actingAs($user)->put(route('admin.contents.update', 'country_club_amenities'), [
            'fields' => [$gallery->id => [UploadedFile::fake()->image('n.jpg')]],
            'remove_gallery' => [$gallery->id => ['/img/country-club/jardin/jardin-2.jpg']],
        ])->assertSessionHasNoErrors();

        $paths = $gallery->fresh()->galleryPaths();
        $this->assertCount(4, $paths);
        $this->assertNotContains('/img/country-club/jardin/jardin-2.jpg', $paths);

        $this->actingAs($user)->put(route('admin.contents.update', 'country_club_reglamento'), [
            'fields' => [$pdf->id => UploadedFile::fake()->create('reglamento.pdf', 100, 'application/pdf')],
        ])->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($pdf->fresh()->value);

        // Rechaza archivos que no son PDF
        $this->actingAs($user)->put(route('admin.contents.update', 'country_club_reglamento'), [
            'fields' => [$pdf->id => UploadedFile::fake()->image('x.jpg')],
        ])->assertSessionHasErrors("fields.{$pdf->id}");
    }

    public function test_panel_section_pages_render(): void
    {
        $user = User::factory()->create();
        foreach (['country_club_portada', 'country_club_presentacion', 'country_club_amenities', 'country_club_beneficios', 'country_club_reglamento'] as $section) {
            $this->actingAs($user)->get(route('admin.contents.edit', $section))->assertOk();
        }
    }
}
