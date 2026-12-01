<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Route::resourceVerbs(['create' => 'nuevo', 'edit' => 'editar']);
        \Illuminate\Support\Carbon::setLocale('es');

        // Datos de la barra del sitio: menú de experiencias y buscador (tecla /).
        \Illuminate\Support\Facades\View::composer('sitio.partes.barra', function ($view) {
            $categorias = \App\Models\Categoria::withCount(['experiencias' => fn ($q) => $q->publicadas()])
                ->orderBy('orden')->get()->where('experiencias_count', '>', 0)->values();
            $experiencias = \App\Models\Experiencia::publicadas()->with('categoria')->orderByDesc('destacada')->orderBy('orden')->get();
            $buscable = [];
            $normal = fn ($t) => \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($t));
            foreach ($experiencias as $e) {
                $buscable[] = ['texto' => $e->nombre, 'tipo' => 'Experiencia', 'href' => route('experiencias.ver', $e),
                    'buscar' => $normal($e->nombre . ' ' . $e->categoria?->nombre . ' ' . $e->ubicacion . ' ' . $e->zona_nombre)];
            }
            foreach ($categorias as $c) {
                $buscable[] = ['texto' => $c->nombre, 'tipo' => 'Categoría', 'href' => route('experiencias', ['categoria' => $c->slug]), 'buscar' => $normal($c->nombre . ' ' . $c->descripcion)];
            }
            foreach (\App\Models\Articulo::publicados()->latest('publicado_en')->take(30)->get() as $a) {
                $buscable[] = ['texto' => $a->titulo, 'tipo' => 'Blog', 'href' => route('blog.ver', $a), 'buscar' => $normal($a->titulo . ' ' . $a->categoria_nombre)];
            }
            foreach ([['Experiencias', 'experiencias'], ['Blog', 'blog'], ['Contacto', 'contacto']] as [$t, $r]) {
                $buscable[] = ['texto' => $t, 'tipo' => 'Sección', 'href' => route($r), 'buscar' => $normal($t)];
            }
            $view->with([
                'barraCategorias' => $categorias->take(6),
                'barraDestacadas' => $experiencias->take(3),
                'barraBuscable' => $buscable,
            ]);
        });
    }
}
