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

    public function test_filtros_del_catalogo(): void
    {
        $this->get('/experiencias?categoria=aventura')->assertSee('Cuatrimotos y cenotes')->assertDontSee('Kayak en manglar');
        $this->get('/experiencias?zona[]=costa')->assertSee('Kayak en manglar')->assertDontSee('Exploración de grutas');
        $this->get('/experiencias?precio=0-1000')->assertSee('Observación estelar')->assertDontSee('Apnea primer contacto');
        $this->get('/experiencias?duracion[]=noche')->assertSee('Observación estelar')->assertDontSee('Kayak en manglar');
        $this->get('/experiencias?q=flamingos')->assertSee('Flamingos en Celestún')->assertDontSee('Kayak en manglar');
    }

    public function test_borradores_y_archivadas_no_se_ven(): void
    {
        Experiencia::where('slug', 'kayak-en-manglar')->update(['estado' => 'archivada']);
        $this->get('/experiencias/kayak-en-manglar')->assertNotFound();
        $this->get('/experiencias')->assertDontSee('Kayak en manglar');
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
