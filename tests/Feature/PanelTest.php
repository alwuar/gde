<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Models\Experiencia;
use App\Models\User;
use App\Support\Ajustes;
use App\Support\Html;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function admin(): User
    {
        return User::first();
    }

    public function test_el_panel_pide_sesion(): void
    {
        $this->get('/panel')->assertRedirect('/panel/entrar');
        $this->get('/panel/experiencias')->assertRedirect('/panel/entrar');
    }

    public function test_pantallas_del_panel(): void
    {
        $this->actingAs($this->admin());
        foreach (['/panel', '/panel/experiencias', '/panel/experiencias/nuevo', '/panel/experiencias/cuatrimotos-y-cenotes/editar', '/panel/categorias', '/panel/articulos', '/panel/articulos/nuevo', '/panel/articulos/izamal-la-ciudad-amarilla/editar', '/panel/mensajes', '/panel/paginas', '/panel/ajustes/contacto', '/panel/ajustes/inicio', '/panel/ajustes/catalogo', '/panel/ajustes/analitica', '/panel/cuenta'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_crear_experiencia_con_fotos_y_listas(): void
    {
        $this->actingAs($this->admin())->post('/panel/experiencias', [
            'nombre' => 'Ruta en bici por Mérida', 'estado' => 'publicada', 'zona' => 'merida', 'moneda' => 'MXN', 'unidad' => 'persona',
            'precio_desde' => '650', 'incluye' => "Bicicleta\nCasco\n\n", 'variantes' => "Bici eléctrica | $250\nFoto del recorrido",
            'foto_nueva' => UploadedFile::fake()->image('bici.jpg', 2400, 1600),
            'galeria_nuevas' => [UploadedFile::fake()->image('otra.png', 800, 600)],
        ])->assertRedirect();

        $e = Experiencia::where('slug', 'ruta-en-bici-por-merida')->firstOrFail();
        $this->assertSame(['Bicicleta', 'Casco'], $e->incluye);
        $this->assertEquals(250, $e->variantes[0]['precio']);
        $this->assertNull($e->variantes[1]['precio']);
        $this->assertStringEndsWith('.webp', $e->foto);
        $this->assertFileExists(public_path($e->foto));
        [$ancho] = getimagesize(public_path($e->foto));
        $this->assertSame(2000, $ancho);
        $this->assertCount(1, $e->galeria);
        $this->get('/experiencias/ruta-en-bici-por-merida')->assertOk()->assertSee('Bici eléctrica');

        foreach ($e->fotos as $f) {
            @unlink(public_path($f));
        }
    }

    public function test_nombres_repetidos_generan_direcciones_distintas(): void
    {
        $this->actingAs($this->admin())->post('/panel/experiencias/cuatrimotos-y-cenotes/duplicar')->assertRedirect();
        $this->assertTrue(Experiencia::where('slug', 'cuatrimotos-y-cenotes-copia')->where('estado', 'borrador')->exists());
    }

    public function test_guardar_articulo_limpia_el_html(): void
    {
        $this->actingAs($this->admin())->post('/panel/articulos', [
            'titulo' => 'Prueba', 'categoria' => 'guias', 'estado' => 'publicado',
            'contenido' => '<div>Hola<br><br>mundo</div><h1>Sección</h1><script>alert(1)</script><a href="javascript:alert(1)">x</a>',
        ])->assertRedirect();
        $a = Articulo::where('slug', 'prueba')->firstOrFail();
        $this->assertSame('<p>Hola</p><p>mundo</p><h2>Sección</h2><a>x</a>', $a->contenido);
        $this->assertNotNull($a->publicado_en);
    }

    public function test_ajustes_guardan_el_numero_limpio(): void
    {
        $this->actingAs($this->admin())->put('/panel/ajustes/contacto', ['whatsapp' => '+52 (999) 123-4567', 'correo' => 'hola@ejemplo.com'])->assertSessionHasNoErrors();
        $this->assertSame('529991234567', Ajustes::get('whatsapp'));
    }

    public function test_todos_los_textos_del_inicio_se_editan_y_vacio_regresa_al_de_ejemplo(): void
    {
        $this->actingAs($this->admin())->put('/panel/ajustes/inicio', [
            'inicio_palabra' => 'Mayab', 'pasos_titulo' => 'Reserva en cuatro pasos y aparta en línea.', 'paso_3_titulo' => 'Aparta',
            'destacadas_titulo' => 'Lo más pedido', 'blog_enlace' => 'Ver todas las guías', 'cta_boton' => 'Hablemos', 'dato_2_numero' => '8 años', 'dato_2_texto' => 'en Yucatán',
            'nosotros_etiqueta' => '',
        ])->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertSee('Mayab')->assertSee('Reserva en cuatro pasos y aparta en línea.')->assertSee('Aparta')
            ->assertSee('Lo más pedido')->assertSee('Ver todas las guías')->assertSee('Hablemos')->assertSee('8 años')
            ->assertSee('Quiénes somos')                                  // vacío: vuelve el texto de ejemplo
            ->assertDontSee('sin pagos en línea');
        $this->assertStringContainsString('48 horas', \App\Support\Ajustes::DEFAULTS['paso_4_texto']);
        $this->actingAs($this->admin())->get('/panel/ajustes/inicio')->assertOk()->assertSee('Cómo reservar')->assertSee('Llamado final');
    }

    public function test_el_editor_recibe_titulos_y_fotos_en_su_formato(): void
    {
        $html = Html::paraEditor('<h2>Uno</h2><figure><img src="/img/a.jpg" alt=""><figcaption>Pie</figcaption></figure>');
        $this->assertStringContainsString('<h1>Uno</h1>', $html);
        $this->assertStringContainsString('data-trix-attachment', $html);
        $this->assertStringContainsString('Pie', $html);
    }
}
