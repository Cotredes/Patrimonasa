<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Document;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UsabilidadTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Asset $casa;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->user = User::factory()->create(['name' => 'Pedro García']);
        $viviendas = Category::create(['name' => 'Viviendas', 'icon' => 'home', 'position' => 0]);
        Category::create(['name' => 'Vehículos', 'icon' => 'car', 'position' => 1]);
        $this->casa = Asset::create(['category_id' => $viviendas->id, 'name' => 'Casa del pueblo', 'slug' => 'casa-del-pueblo', 'details' => ['postal_code' => '28001', 'holder' => 'Pedro']]);
        Document::create(['asset_id' => $this->casa->id, 'title' => 'Escrituras', 'original_name' => 'escrituras.pdf', 'path' => 'documents/escrituras.pdf', 'mime_type' => 'application/pdf', 'size' => 1000, 'type' => 'Escritura', 'expires_at' => now()->subDay()]);
        Reminder::create(['asset_id' => $this->casa->id, 'title' => 'Pagar el IBI', 'due_date' => now()->addDays(2)]);
    }

    public function test_todas_las_pantallas_cargan_con_datos(): void
    {
        $this->actingAs($this->user);
        $document = Document::firstOrFail();

        foreach ([
            route('home'), route('home', ['q' => 'casa']), route('home', ['q' => 'nada-de-nada']), route('add'),
            route('assets.index'), route('assets.index', ['archivados' => 1]), route('assets.index', ['q' => 'casa']),
            route('assets.create'), route('assets.show', $this->casa), route('assets.edit', $this->casa),
            route('documents.all'), route('documents.all', ['importantes' => 1]), route('documents.create'), route('documents.create', ['bien' => $this->casa->id]), route('documents.edit', $document),
            route('reminders.index'), route('categories.index'), route('trash.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_la_busqueda_del_inicio_enseña_resultados_y_nada_mas(): void
    {
        $html = $this->actingAs($this->user)->get(route('home', ['q' => 'escrituras']))->assertOk()->getContent();

        $this->assertStringContainsString('Resultados para «escrituras»', $html);
        $this->assertStringContainsString('Escrituras', $html);
        $this->assertStringNotContainsString('¿Qué quieres hacer?', $html);
    }

    public function test_el_inicio_avisa_de_fechas_cercanas(): void
    {
        $this->actingAs($this->user)->get(route('home'))->assertOk()
            ->assertSee('Tienes 1 fecha cerca')
            ->assertSee('Pagar el IBI')
            ->assertSee('En 2 días');
    }

    public function test_la_ficha_enseña_los_datos_en_español(): void
    {
        $this->actingAs($this->user)->get(route('assets.show', $this->casa))->assertOk()
            ->assertSee('Código postal')
            ->assertSee('Titular')
            ->assertDontSee('Postal code');
    }

    public function test_se_puede_guardar_un_papel_sin_elegir_bien(): void
    {
        $this->actingAs($this->user)->post(route('documents.store.general'), [
            'files' => [UploadedFile::fake()->create('seguro.pdf', 50, 'application/pdf')],
            'type' => 'Seguro',
        ])->assertRedirect(route('documents.all'))->assertSessionHas('success', 'Se ha guardado 1 documento en tus documentos.');

        $this->assertDatabaseHas('documents', ['title' => 'seguro', 'type' => 'Seguro', 'asset_id' => null]);
    }

    public function test_se_puede_guardar_un_papel_eligiendo_el_bien(): void
    {
        $this->actingAs($this->user)->post(route('documents.store.general'), [
            'asset_id' => $this->casa->id,
            'files' => [UploadedFile::fake()->create('ibi.pdf', 50, 'application/pdf')],
        ])->assertRedirect(route('assets.show', $this->casa));

        $this->assertDatabaseHas('documents', ['title' => 'ibi', 'asset_id' => $this->casa->id]);
    }

    public function test_un_bien_archivado_se_puede_encontrar_y_recuperar(): void
    {
        $this->actingAs($this->user)->post(route('assets.archive', $this->casa))->assertSessionHas('success');
        $this->get(route('home'));
        $this->get(route('assets.index'))->assertDontSee('Casa del pueblo');
        $this->get(route('assets.index', ['archivados' => 1]))->assertSee('Casa del pueblo');

        $this->post(route('assets.unarchive', $this->casa))->assertRedirect(route('assets.show', $this->casa));
        $this->assertNull($this->casa->fresh()->archived_at);
    }

    public function test_una_categoria_archivada_se_puede_reactivar_y_el_icono_se_elige_de_la_lista(): void
    {
        $category = Category::where('icon', 'car')->firstOrFail();
        $this->actingAs($this->user)->post(route('categories.archive', $category));
        $this->assertTrue($category->fresh()->is_archived);

        $this->post(route('categories.restore', $category))->assertSessionHas('success');
        $this->assertFalse($category->fresh()->is_archived);

        $this->post(route('categories.store'), ['name' => 'Barcos', 'icon' => 'boat'])->assertSessionHasNoErrors();
        $this->post(route('categories.store'), ['name' => 'Rara', 'icon' => '<script>'])->assertSessionHasErrors('icon');
    }

    public function test_enviar_un_papel_a_la_papelera_vuelve_a_su_bien(): void
    {
        $document = Document::firstOrFail();

        $this->actingAs($this->user)->delete(route('documents.trash', $document))->assertRedirect(route('assets.show', $this->casa));
        $this->assertSoftDeleted('documents', ['id' => $document->id]);
    }

    public function test_los_errores_salen_en_español(): void
    {
        $this->actingAs($this->user)->from(route('assets.create'))
            ->post(route('assets.store'), ['name' => ''])
            ->assertSessionHasErrors(['name' => 'Falta rellenar el nombre.', 'category_id' => 'Falta rellenar el tipo de bien.']);
    }
}
