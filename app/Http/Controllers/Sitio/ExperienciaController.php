<?php

namespace App\Http\Controllers\Sitio;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Experiencia;
use App\Support\Ajustes;
use Illuminate\Http\Request;

class ExperienciaController extends Controller
{
    public function index(Request $request)
    {
        $f = [
            'q' => trim((string) $request->query('q')),
            'categoria' => (string) $request->query('categoria'),
            'zona' => array_values(array_intersect((array) $request->query('zona', []), array_keys(config('gde.zonas')))),
            'precio' => (string) $request->query('precio'),
            'duracion' => array_values(array_intersect((array) $request->query('duracion', []), array_keys(config('gde.duraciones')))),
            'orden' => in_array($request->query('orden'), ['precio', 'nombre'], true) ? $request->query('orden') : 'recomendadas',
        ];

        $q = Experiencia::publicadas()->with('categoria');
        if ($f['q'] !== '') {
            $q->where(fn ($w) => $w->where('nombre', 'like', "%{$f['q']}%")
                ->orWhere('descripcion_corta', 'like', "%{$f['q']}%")
                ->orWhere('ubicacion', 'like', "%{$f['q']}%"));
        }
        if ($f['categoria'] !== '') {
            $q->whereHas('categoria', fn ($c) => $c->where('slug', $f['categoria']));
        }
        if ($f['zona']) {
            $q->whereIn('zona', $f['zona']);
        }
        if ($f['duracion']) {
            $q->whereIn('duracion_tipo', $f['duracion']);
        }
        $rangos = self::rangos();
        if (isset($rangos[$f['precio']])) {
            [$min, $max] = $rangos[$f['precio']]['limites'];
            $q->where('precio_desde', '>=', $min);
            if ($max !== null) {
                $q->where('precio_desde', '<', $max);
            }
        }
        match ($f['orden']) {
            'precio' => $q->orderByRaw('precio_desde is null')->orderBy('precio_desde'),
            'nombre' => $q->orderBy('nombre'),
            default => $q->orderByDesc('destacada')->orderBy('orden'),
        };

        $conteos = Experiencia::publicadas()->selectRaw('categoria_id, count(*) as n')->groupBy('categoria_id')->pluck('n', 'categoria_id');
        $categorias = Categoria::orderBy('orden')->get()->filter(fn ($c) => ($conteos[$c->id] ?? 0) > 0);
        // El filtro de duración solo aparece si alguna experiencia tiene el dato.
        $duraciones = array_intersect_key(config('gde.duraciones'), array_flip(Experiencia::publicadas()->whereNotNull('duracion_tipo')->distinct()->pluck('duracion_tipo')->all()));

        return view('sitio.experiencias', [
            'experiencias' => $q->get(),
            'f' => $f,
            'categorias' => $categorias,
            'rangos' => $rangos,
            'duraciones' => $duraciones,
            'filtrosActivos' => count($f['zona']) + count($f['duracion']) + ($f['precio'] !== '' ? 1 : 0),
        ]);
    }

    public function show(Experiencia $experiencia)
    {
        abort_unless($experiencia->estado === 'publicada' || auth()->check(), 404);
        $experiencia->load('categoria');

        $similares = Experiencia::publicadas()->whereKeyNot($experiencia->id)
            ->orderByRaw('categoria_id = ? desc', [$experiencia->categoria_id])->orderBy('orden')->take(4)->get();

        return view('sitio.experiencia', [
            'e' => $experiencia,
            'similares' => $similares,
            'articulos' => $experiencia->articulos()->publicados()->latest('publicado_en')->take(2)->get(),
        ]);
    }

    /** Rangos del filtro de precio: "0-1000,1000-2000,2000-" en Ajustes. */
    public static function rangos(): array
    {
        $texto = Ajustes::get('rangos_precio') ?: config('gde.rangos_precio');
        $out = [];
        foreach (array_filter(array_map('trim', explode(',', $texto))) as $r) {
            [$min, $max] = array_pad(explode('-', $r), 2, '');
            $min = (int) $min;
            $max = $max === '' ? null : (int) $max;
            $etiqueta = $min === 0 && $max ? 'Hasta $' . number_format($max) : ($max ? '$' . number_format($min) . ' a $' . number_format($max) : 'Más de $' . number_format($min));
            $out["$min-" . ($max ?? '')] = ['etiqueta' => $etiqueta, 'limites' => [$min, $max]];
        }

        return $out;
    }
}
