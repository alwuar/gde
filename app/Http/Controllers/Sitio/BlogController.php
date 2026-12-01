<?php

namespace App\Http\Controllers\Sitio;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Support\Html;

class BlogController extends Controller
{
    public function index(?string $categoria = null)
    {
        abort_if($categoria !== null && ! array_key_exists($categoria, config('gde.categorias_blog')), 404);

        $q = Articulo::publicados()->orderByDesc('publicado_en');
        if ($categoria) {
            $q->where('categoria', $categoria);
        }
        $articulos = $q->paginate(9);
        $destacado = null;
        if (! $categoria && $articulos->currentPage() === 1) {
            $destacado = Articulo::publicados()->where('destacado', true)->latest('publicado_en')->first() ?? $articulos->first();
        }

        return view('sitio.blog', [
            'articulos' => $articulos,
            'destacado' => $destacado,
            'categoria' => $categoria,
            'categoriasConArticulos' => Articulo::publicados()->distinct()->pluck('categoria')->all(),
        ]);
    }

    public function show(Articulo $articulo)
    {
        abort_unless($articulo->estado === 'publicado' && $articulo->publicado_en?->isPast() || auth()->check(), 404);
        [$contenido, $indice] = Html::conIndice(Html::limpiar($articulo->contenido));

        return view('sitio.articulo', [
            'a' => $articulo,
            'contenido' => $contenido,
            'indice' => $indice,
            'experiencias' => $articulo->experiencias()->publicadas()->with('categoria')->get(),
            'mas' => Articulo::publicados()->whereKeyNot($articulo->id)
                ->orderByRaw('categoria = ? desc', [$articulo->categoria])->latest('publicado_en')->take(3)->get(),
        ]);
    }
}
