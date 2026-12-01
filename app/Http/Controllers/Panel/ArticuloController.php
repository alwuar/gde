<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Experiencia;
use App\Support\Html;
use App\Support\Imagenes;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticuloController extends Controller
{
    public function index(Request $request)
    {
        $q = Articulo::orderByRaw("estado = 'borrador' desc")->orderByDesc('publicado_en')->orderByDesc('updated_at');
        if ($buscar = trim((string) $request->query('q'))) {
            $q->where('titulo', 'like', "%$buscar%");
        }

        return view('panel.articulos.index', ['articulos' => $q->get(), 'buscar' => $buscar]);
    }

    public function create()
    {
        return view('panel.articulos.form', ['a' => new Articulo(['estado' => 'borrador', 'categoria' => 'guias', 'autor' => 'Equipo de El guía']), 'experiencias' => Experiencia::orderBy('nombre')->get(), 'relacionadas' => []]);
    }

    public function store(Request $request)
    {
        $a = new Articulo();
        $this->guardar($request, $a);

        return redirect()->route('panel.articulos.edit', $a)->with('ok', 'Artículo creado.');
    }

    public function edit(Articulo $articulo)
    {
        return view('panel.articulos.form', ['a' => $articulo, 'experiencias' => Experiencia::orderBy('nombre')->get(), 'relacionadas' => $articulo->experiencias()->pluck('experiencias.id')->all()]);
    }

    public function update(Request $request, Articulo $articulo)
    {
        $this->guardar($request, $articulo);

        return back()->with('ok', 'Cambios guardados.');
    }

    public function destroy(Articulo $articulo)
    {
        Imagenes::borrar($articulo->portada);
        $articulo->delete();

        return redirect()->route('panel.articulos.index')->with('ok', 'Artículo eliminado.');
    }

    /** Imágenes que se insertan dentro del texto del artículo (editor). */
    public function subirImagen(Request $request)
    {
        $request->validate(['imagen' => ['required', 'image', 'max:12288']]);

        return response()->json(['url' => '/' . Imagenes::guardar($request->file('imagen'), 'articulos', 1600)]);
    }

    private function guardar(Request $request, Articulo $a): void
    {
        $d = $request->validate([
            'titulo' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash'],
            'categoria' => ['required', Rule::in(array_keys(config('gde.categorias_blog')))],
            'resumen' => ['nullable', 'string', 'max:400'],
            'contenido' => ['nullable', 'string'],
            'autor' => ['nullable', 'string', 'max:100'],
            'estado' => ['required', Rule::in(['borrador', 'publicado'])],
            'publicado_en' => ['nullable', 'date'],
            'destacado' => ['boolean'],
            'portada_alt' => ['nullable', 'string', 'max:200'],
            'seo_titulo' => ['nullable', 'string', 'max:70'],
            'seo_descripcion' => ['nullable', 'string', 'max:300'],
            'portada_nueva' => ['nullable', 'image', 'max:12288'],
            'experiencias' => ['nullable', 'array'],
            'experiencias.*' => ['integer', 'exists:experiencias,id'],
        ], [], ['portada_nueva' => 'portada', 'publicado_en' => 'fecha de publicación']);

        $a->fill(collect($d)->only(['titulo', 'categoria', 'resumen', 'autor', 'estado', 'portada_alt', 'seo_titulo', 'seo_descripcion'])->all());
        $a->autor = $a->autor ?: 'Equipo de El guía';
        $a->contenido = Html::limpiar($d['contenido'] ?? '');
        $a->destacado = $request->boolean('destacado');
        $a->publicado_en = ! empty($d['publicado_en']) ? Carbon::parse($d['publicado_en']) : ($a->estado === 'publicado' ? ($a->publicado_en ?? now()) : $a->publicado_en);
        $base = Str::slug(($d['slug'] ?? null) ?: $d['titulo']) ?: 'articulo';
        $slug = $base;
        $i = 2;
        while (Articulo::where('slug', $slug)->when($a->id, fn ($q) => $q->whereKeyNot($a->id))->exists()) {
            $slug = $base . '-' . $i++;
        }
        $a->slug = $slug;
        if ($request->hasFile('portada_nueva')) {
            Imagenes::borrar($a->portada);
            $a->portada = Imagenes::guardar($request->file('portada_nueva'), 'articulos');
        } elseif ($request->boolean('quitar_portada')) {
            Imagenes::borrar($a->portada);
            $a->portada = null;
        }
        $a->save();
        $a->experiencias()->sync($d['experiencias'] ?? []);
    }
}
