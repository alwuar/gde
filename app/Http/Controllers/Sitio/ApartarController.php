<?php

namespace App\Http\Controllers\Sitio;

use App\Http\Controllers\Controller;
use App\Models\Experiencia;
use App\Support\Nerby;
use Illuminate\Http\Request;

/** Calendario y apartado de una experiencia: el sitio le pregunta a Nerby y manda al cliente a pagar allá */
class ApartarController extends Controller
{
    private function publicada(Experiencia $e): Experiencia
    {
        abort_unless($e->estado === 'publicada' && Nerby::activo(), 404);
        return $e;
    }

    public function calendario(Request $request, Experiencia $experiencia)
    {
        $mes = preg_match('/^20\d\d-(0[1-9]|1[0-2])$/', (string) $request->query('mes')) ? $request->query('mes') : null;
        $j = Nerby::calendario($this->publicada($experiencia), $mes);
        if (! $j || empty($j['ok'])) return response()->json(['ok' => false], 503);
        return response()->json(['ok' => true, 'mes' => $j['mes'], 'experiencia' => $j['experiencia'], 'dias' => $j['dias']])
            ->header('Cache-Control', 'private, max-age=30');
    }

    public function apartar(Request $request, Experiencia $experiencia)
    {
        $e = $this->publicada($experiencia);
        // Trampas para robots: campo oculto y envío en menos de 3 segundos
        if (filled($request->input('sitio_web')) || (int) $request->input('t') > now()->timestamp - 3) return back();
        $d = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d'], 'hora' => ['nullable', 'string', 'max:5'], 'personas' => ['required', 'integer', 'min:1', 'max:500'],
            'variante' => ['nullable', 'string', 'max:120'], 'nombre' => ['required', 'string', 'max:160'], 'email' => ['required', 'email', 'max:160'],
            'telefono' => ['required', 'string', 'max:30'], 'notas' => ['nullable', 'string', 'max:1000'],
        ], [], ['email' => 'correo', 'telefono' => 'WhatsApp']);
        $r = Nerby::apartar($e, $d);
        if (! $r['ok']) return back()->withInput()->withErrors(['apartar' => $r['mensaje']])->withFragment('reservar');
        return redirect()->away($r['url']);
    }
}
