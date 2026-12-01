<?php

namespace App\Http\Controllers\Sitio;

use App\Http\Controllers\Controller;
use App\Mail\NuevoMensaje;
use App\Models\Mensaje;
use App\Support\Ajustes;
use App\Support\Whatsapp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactoController extends Controller
{
    public function show()
    {
        return view('sitio.contacto', ['inicio' => now()->timestamp]);
    }

    public function enviar(Request $request)
    {
        // Antispam: campo oculto vacío y al menos 3 segundos entre abrir y enviar.
        if (filled($request->input('sitio_web')) || (now()->timestamp - (int) $request->input('t', 0)) < 3) {
            return redirect()->route('contacto')->with('enviado', true);
        }

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'contacto' => ['required', 'string', 'max:160'],
            'motivo' => ['nullable', 'string', 'max:120'],
            'mensaje' => ['required', 'string', 'min:5', 'max:3000'],
            'privacidad' => ['accepted'],
        ], [
            'nombre.required' => 'Escribe tu nombre.',
            'contacto.required' => 'Escribe tu correo o teléfono para poder responderte.',
            'mensaje.required' => 'Cuéntanos en qué te ayudamos.',
            'mensaje.min' => 'Cuéntanos un poco más en tu mensaje.',
            'privacidad.accepted' => 'Necesitamos que aceptes el aviso de privacidad.',
        ]);
        unset($datos['privacidad']);

        $mensaje = Mensaje::create($datos + ['ip' => $request->ip()]);

        $destino = Ajustes::get('correo_avisos') ?: Ajustes::get('correo');
        if ($destino) {
            try {
                Mail::to($destino)->send(new NuevoMensaje($mensaje));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('contacto')->with('enviado', true);
    }

    /** Redirige a WhatsApp con el mensaje general (para enlaces cortos en redes). */
    public function whatsapp()
    {
        return redirect()->away(Whatsapp::enlace());
    }
}
