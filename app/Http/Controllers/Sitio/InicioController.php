<?php

namespace App\Http\Controllers\Sitio;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Categoria;
use App\Models\Experiencia;

class InicioController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount(['experiencias' => fn ($q) => $q->publicadas()])
            ->orderBy('orden')->get()->where('experiencias_count', '>', 0)->take(4);

        $destacadas = Experiencia::publicadas()->where('destacada', true)->with('categoria')->orderBy('orden')->take(4)->get();
        if ($destacadas->count() < 2) {
            $destacadas = Experiencia::publicadas()->with('categoria')->orderBy('orden')->take(4)->get();
        }

        return view('sitio.inicio', [
            'categorias' => $categorias,
            'destacadas' => $destacadas,
            'total' => Experiencia::publicadas()->count(),
            'articulos' => Articulo::publicados()->orderByDesc('destacado')->orderByDesc('publicado_en')->take(3)->get(),
        ]);
    }
}
