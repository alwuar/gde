<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Mensaje;

class MensajeController extends Controller
{
    public function index()
    {
        return view('panel.mensajes.index', ['mensajes' => Mensaje::latest()->paginate(30)]);
    }

    public function show(Mensaje $mensaje)
    {
        if (! $mensaje->leido_en) {
            $mensaje->update(['leido_en' => now()]);
        }

        return view('panel.mensajes.show', ['m' => $mensaje]);
    }

    public function destroy(Mensaje $mensaje)
    {
        $mensaje->delete();

        return redirect()->route('panel.mensajes.index')->with('ok', 'Mensaje eliminado.');
    }
}
