<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Experiencia;
use App\Models\Mensaje;
use App\Support\Whatsapp;

class ResumenController extends Controller
{
    public function index()
    {
        $pendientes = [];
        if (! Whatsapp::numero()) {
            $pendientes[] = ['Agrega el número de WhatsApp para que funcionen los botones de reservar.', route('panel.ajustes', 'contacto')];
        }
        if (! \App\Support\Ajustes::get('ga4_id')) {
            $pendientes[] = ['Conecta Google Analytics para medir visitas y clics a WhatsApp.', route('panel.ajustes', 'analitica')];
        }
        if (\App\Models\Pagina::where('contenido', 'like', '%[Contenido pendiente%')->exists()) {
            $pendientes[] = ['Escribe el aviso de privacidad y las políticas.', route('panel.paginas.index')];
        }

        return view('panel.resumen', [
            'experiencias' => Experiencia::publicadas()->count(),
            'borradores' => Experiencia::where('estado', 'borrador')->count(),
            'articulos' => Articulo::publicados()->count(),
            'sinLeer' => Mensaje::whereNull('leido_en')->count(),
            'mensajes' => Mensaje::latest()->take(5)->get(),
            'pendientes' => $pendientes,
        ]);
    }
}
