<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Models\Experiencia;
use App\Models\Mensaje;
use App\Support\Ajustes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitioTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_las_paginas_publicas_responden(): void
    {
        foreach (['/', '/experiencias', '/experiencias/cuatrimotos-y-cenotes', '/blog', '/blog/izamal-la-ciudad-amarilla', '/contacto', '/aviso-de-privacidad', '/terminos-y-condiciones', '/politicas-de-reservacion', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    /** Solo el bloque de resultados del catálogo (la barra lista todas las experiencias en su buscador). */
    private function resultados(string $url): string
    {
        $html = $this->get($url)->assertOk()->getContent();
        $inicio = strpos($html, '<div class="resultados">');

        return substr($html, $inicio, strpos($html, '</form>', $inicio) - $inicio);
    }

    public function test_filtros_del_catalogo(): void
    {
        $casos = [
            ['/experiencias?categoria=aventura', 'Cuatrimotos y cenotes', 'Kayak en manglar'],
            ['/experiencias?zona[]=costa', 'Kayak en manglar', 'Exploración de grutas'],
            ['/experiencias?precio=0-1000', 'Observación estelar', 'Apnea primer contacto'],
            ['/experiencias?duracion[]=noche', 'Observación estelar', 'Kayak en manglar'],
            ['/experiencias?q=flamingos', 'Flamingos en Celestún', 'Kayak en manglar'],
        ];
        foreach ($casos as [$url, $si, $no]) {
            $r = $this->resultados($url);
            $this->assertStringContainsString($si, $r, $url);
            $this->assertStringNotContainsString($no, $r, $url);
        }
    }

    public function test_borradores_y_archivadas_no_se_ven(): void
    {
        Experiencia::where('slug', 'kayak-en-manglar')->update(['estado' => 'archivada']);
        $this->get('/experiencias/kayak-en-manglar')->assertNotFound();
        $this->assertStringNotContainsString('Kayak en manglar', $this->resultados('/experiencias'));
        $this->get('/')->assertDontSee('kayak-en-manglar');
        $this->get('/blog/cenotes-abiertos-semiabiertos-y-de-caverna')->assertNotFound();
    }

    public function test_articulo_programado_espera_su_fecha(): void
    {
        $a = Articulo::where('slug', 'celestun-y-sus-flamingos-cuando-ir')->first();
        $a->update(['estado' => 'publicado', 'publicado_en' => now()->addDay()]);
        $this->get('/blog/' . $a->slug)->assertNotFound();
        $this->travel(2)->days();
        $this->get('/blog/' . $a->slug)->assertOk();
    }

    public function test_boton_de_reservar_usa_el_numero_de_ajustes_y_el_nombre(): void
    {
        Ajustes::guardar(['whatsapp' => '52 999 123 4567']);
        $html = $this->get('/experiencias/cuatrimotos-y-cenotes')->assertOk()->getContent();
        $this->assertStringContainsString('https://wa.me/529991234567?text=', $html);
        $this->assertStringContainsString(rawurlencode('Experiencia: Cuatrimotos y cenotes'), $html);
    }

    public function test_formulario_de_contacto_valida_y_guarda(): void
    {
        $this->post('/contacto', ['t' => now()->subMinute()->timestamp])->assertSessionHasErrors(['nombre', 'contacto', 'mensaje', 'privacidad']);
        $this->post('/contacto', ['nombre' => 'Ana', 'contacto' => 'ana@correo.com', 'motivo' => 'Otro', 'mensaje' => 'Somos cuatro en enero.', 'privacidad' => '1', 't' => now()->subMinute()->timestamp])
            ->assertRedirect('/contacto')->assertSessionHas('enviado');
        $this->assertSame(1, Mensaje::count());
    }

    public function test_el_antispam_descarta_bots_sin_guardar(): void
    {
        $this->post('/contacto', ['nombre' => 'Bot', 'contacto' => 'b@b.com', 'mensaje' => 'spam spam', 'privacidad' => '1', 'sitio_web' => 'http://spam', 't' => now()->subMinute()->timestamp])->assertRedirect('/contacto');
        $this->post('/contacto', ['nombre' => 'Bot', 'contacto' => 'b@b.com', 'mensaje' => 'spam spam', 'privacidad' => '1', 't' => now()->timestamp])->assertRedirect('/contacto');
        $this->assertSame(0, Mensaje::count());
    }

    public function test_sitemap_incluye_fichas_y_articulos_publicados(): void
    {
        $this->get('/sitemap.xml')->assertSee(route('experiencias.ver', 'flamingos-celestun'), false)
            ->assertSee(route('blog.ver', 'izamal-la-ciudad-amarilla'), false)
            ->assertDontSee('cenotes-abiertos', false);
    }
}
