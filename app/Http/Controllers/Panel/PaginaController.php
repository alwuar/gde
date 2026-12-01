<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Pagina;
use App\Support\Html;
use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function index()
    {
        return view('panel.paginas.index', ['paginas' => Pagina::orderBy('titulo')->get()]);
    }

    public function edit(Pagina $pagina)
    {
        return view('panel.paginas.form', ['p' => $pagina]);
    }

    public function update(Request $request, Pagina $pagina)
    {
        $d = $request->validate(['titulo' => ['required', 'string', 'max:120'], 'contenido' => ['nullable', 'string']]);
        $pagina->update(['titulo' => $d['titulo'], 'contenido' => Html::limpiar($d['contenido'] ?? '')]);

        return back()->with('ok', 'Página guardada.');
    }
}
