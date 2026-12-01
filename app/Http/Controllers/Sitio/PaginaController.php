<?php

namespace App\Http\Controllers\Sitio;

use App\Http\Controllers\Controller;
use App\Models\Pagina;
use App\Support\Html;

class PaginaController extends Controller
{
    public function show(string $slug)
    {
        $pagina = Pagina::where('slug', $slug)->firstOrFail();

        return view('sitio.pagina', ['p' => $pagina, 'contenido' => Html::limpiar($pagina->contenido)]);
    }
}
