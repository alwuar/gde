<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Support\Imagenes;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoriaController extends Controller
{
    public function index()
    {
        return view('panel.categorias', ['categorias' => Categoria::withCount('experiencias')->orderBy('orden')->get()]);
    }

    public function store(Request $request)
    {
        $d = $this->validar($request);
        $c = new Categoria(['orden' => (Categoria::max('orden') ?? 0) + 1]);
        $this->llenar($c, $d, $request);

        return back()->with('ok', 'Categoría agregada.');
    }

    public function edit(Categoria $categoria)
    {
        return redirect()->route('panel.categorias.index');
    }

    public function update(Request $request, Categoria $categoria)
    {
        $this->llenar($categoria, $this->validar($request), $request);

        return back()->with('ok', 'Categoría guardada.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->experiencias()->exists()) {
            return back()->with('error', 'No se puede borrar: tiene experiencias. Cámbialas de categoría primero.');
        }
        Imagenes::borrar($categoria->foto);
        $categoria->delete();

        return back()->with('ok', 'Categoría eliminada.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:80'],
            'descripcion' => ['nullable', 'string', 'max:160'],
            'orden' => ['nullable', 'integer', 'min:0'],
            'foto_nueva' => ['nullable', 'image', 'max:12288'],
        ]);
    }

    private function llenar(Categoria $c, array $d, Request $request): void
    {
        $c->nombre = $d['nombre'];
        $c->descripcion = $d['descripcion'] ?? null;
        if (isset($d['orden'])) {
            $c->orden = $d['orden'];
        }
        if (! $c->slug) {
            $base = Str::slug($d['nombre']);
            $slug = $base;
            $i = 2;
            while (Categoria::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $c->slug = $slug;
        }
        if ($request->hasFile('foto_nueva')) {
            Imagenes::borrar($c->foto);
            $c->foto = Imagenes::guardar($request->file('foto_nueva'), 'categorias', 1200);
        }
        $c->save();
    }
}
