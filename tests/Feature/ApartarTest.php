<?php

namespace Tests\Feature;

use App\Models\Experiencia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Pre-reservas con Nerby: el sitio sincroniza su catálogo, pasa el calendario y manda al cliente a pagar allá */
class ApartarTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private Experiencia $e;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.nerby.url' => 'https://nerby.test', 'services.nerby.llave' => 'nby_7_' . str_repeat('a', 40)]);
        $this->e = Experiencia::where('slug', 'cuatrimotos-y-cenotes')->firstOrFail();
    }

    public function test_sin_llave_la_ficha_solo_tiene_whatsapp(): void
    {
        config(['services.nerby.llave' => null]);
        $this->get('/experiencias/cuatrimotos-y-cenotes')->assertOk()->assertDontSee('data-apartar', false)->assertSee('Solicitar reservación');
        $this->get('/experiencias/cuatrimotos-y-cenotes/calendario')->assertNotFound();
    }

    public function test_la_ficha_trae_el_calendario_y_lo_pide_a_nerby_con_la_llave(): void
    {
        Http::fake(['nerby.test/*' => Http::response(['ok' => true, 'mes' => '2026-12', 'experiencia' => ['reservable' => true, 'porcentaje' => 30], 'dias' => [['fecha' => '2026-12-12', 'estado' => 'libre', 'horarios' => []]]])]);
        $this->get('/experiencias/cuatrimotos-y-cenotes')->assertOk()->assertSee('data-apartar', false);
        $this->getJson('/experiencias/cuatrimotos-y-cenotes/calendario?mes=2026-12')->assertOk()->assertJsonPath('dias.0.estado', 'libre');
        Http::assertSent(fn (Request $r) => $r->url() === 'https://nerby.test/api/experiencias/' . $this->e->id . '/calendario?mes=2026-12'
            && $r->hasHeader('Authorization', 'Bearer nby_7_' . str_repeat('a', 40)));
    }

    public function test_apartar_manda_a_pagar_a_nerby_o_regresa_el_motivo(): void
    {
        Http::fake(['nerby.test/*' => Http::sequence()
            ->push(['ok' => true, 'folio' => 'PR-0001', 'url' => 'https://reservas.elguiadeexperiencias.com/prereserva/abc'], 201)
            ->push(['ok' => false, 'mensaje' => 'Esa fecha ya no está disponible. Elige otra.'], 422)]);
        $datos = ['fecha' => '2026-12-12', 'hora' => '08:00', 'personas' => 3, 'nombre' => 'Lucía Pérez', 'email' => 'lucia@correo.mx', 'telefono' => '9991234567', 't' => now()->timestamp - 10];
        $this->post('/experiencias/cuatrimotos-y-cenotes/apartar', $datos)->assertRedirect('https://reservas.elguiadeexperiencias.com/prereserva/abc');
        Http::assertSent(fn (Request $r) => $r->method() === 'POST' && $r['personas'] === 3 && ! isset($r['precio']));

        $this->from('/experiencias/cuatrimotos-y-cenotes')->post('/experiencias/cuatrimotos-y-cenotes/apartar', $datos)
            ->assertRedirect('/experiencias/cuatrimotos-y-cenotes#reservar')->assertSessionHasErrors(['apartar' => 'Esa fecha ya no está disponible. Elige otra.']);

        // Robots: no llega a Nerby
        Http::fake();
        $this->post('/experiencias/cuatrimotos-y-cenotes/apartar', ['sitio_web' => 'spam'] + $datos)->assertRedirect();
        Http::assertNothingSent();
    }

    public function test_guardar_en_el_panel_sincroniza_con_nerby(): void
    {
        Http::fake(['nerby.test/*' => Http::sequence()->push(['ok' => true])->push([], 500)]);
        $u = User::firstOrFail();
        $this->actingAs($u)->put(route('panel.experiencias.update', $this->e), [
            'nombre' => $this->e->nombre, 'estado' => 'publicada', 'zona' => $this->e->zona, 'moneda' => 'MXN', 'unidad' => 'persona',
            'precio_desde' => 1450, 'variantes' => "Con comida | 1800\nSolo tour",
        ])->assertSessionHas('ok')->assertSessionMissing('aviso');
        Http::assertSent(fn (Request $r) => $r->method() === 'PUT' && $r->url() === 'https://nerby.test/api/experiencias/' . $this->e->id
            && $r['precio'] == 1450 && $r['variantes'] === [['nombre' => 'Con comida', 'precio' => 1800.0]] && $r['activa'] === true);

        // Nerby no contesta: se guarda igual y se avisa
        $this->actingAs($u)->put(route('panel.experiencias.update', $this->e), ['nombre' => $this->e->nombre, 'estado' => 'publicada', 'zona' => $this->e->zona, 'moneda' => 'MXN', 'unidad' => 'persona'])
            ->assertSessionHas('aviso');
    }
}
