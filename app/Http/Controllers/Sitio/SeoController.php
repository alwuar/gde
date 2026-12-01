<?php

namespace App\Http\Controllers\Sitio;

use App\Http\Controllers\Controller;
use App\Models\Articulo;
use App\Models\Experiencia;
use App\Models\Pagina;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = [
            ['loc' => route('inicio'), 'lastmod' => null],
            ['loc' => route('experiencias'), 'lastmod' => Experiencia::publicadas()->max('updated_at')],
            ['loc' => route('blog'), 'lastmod' => Articulo::publicados()->max('updated_at')],
            ['loc' => route('contacto'), 'lastmod' => null],
        ];
        foreach (Experiencia::publicadas()->get(['slug', 'updated_at']) as $e) {
            $urls[] = ['loc' => route('experiencias.ver', $e), 'lastmod' => $e->updated_at];
        }
        foreach (Articulo::publicados()->get(['slug', 'updated_at']) as $a) {
            $urls[] = ['loc' => route('blog.ver', $a), 'lastmod' => $a->updated_at];
        }
        foreach (Pagina::all() as $p) {
            if (\Route::has('legal.' . $p->slug)) {
                $urls[] = ['loc' => route('legal.' . $p->slug), 'lastmod' => $p->updated_at];
            }
        }

        return response()->view('sitio.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $texto = "User-agent: *\nDisallow: /panel\n\nSitemap: " . route('sitemap') . "\n";

        return response($texto)->header('Content-Type', 'text/plain');
    }
}
