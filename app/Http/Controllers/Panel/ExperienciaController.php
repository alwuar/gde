<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Experiencia;
use App\Support\Imagenes;
use App\Support\Nerby;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExperienciaController extends Controller
{
    public const ESTADOS = ['publicada' => 'Publicada', 'borrador' => 'Borrador', 'archivada' => 'Archivada'];

    public function index(Request $request)
    {
        $estado = $request->query('estado', 'activas');
        $q = Experiencia::with('categoria')->orderBy('orden')->orderBy('nombre');
        $estado === 'archivadas' ? $q->where('estado', 'archivada') : $q->where('estado', '!=', 'archivada');
        if ($buscar = trim((string) $request->query('q'))) {
            $q->where('nombre', 'like', "%$buscar%");
        }

        return view('panel.experiencias.index', [
            'experiencias' => $q->get(),
            'estado' => $estado,
            'buscar' => $buscar,
            'archivadas' => Experiencia::where('estado', 'archivada')->count(),
        ]);
    }

    public function create()
    {
        return view('panel.experiencias.form', ['e' => new Experiencia(['estado' => 'borrador', 'unidad' => 'persona', 'moneda' => 'MXN', 'zona' => 'merida']), 'categorias' => Categoria::orderBy('orden')->get()]);
    }

    public function store(Request $request)
    {
        $e = new Experiencia();
        $this->guardar($request, $e);

        return redirect()->route('panel.experiencias.edit', $e)->with('ok', 'Experiencia creada.')->with('aviso', $this->nerby($e));
    }

    public function edit(Experiencia $experiencia)
    {
        return view('panel.experiencias.form', ['e' => $experiencia, 'categorias' => Categoria::orderBy('orden')->get()]);
    }

    public function update(Request $request, Experiencia $experiencia)
    {
        $this->guardar($request, $experiencia);

        return back()->with('ok', 'Cambios guardados.')->with('aviso', $this->nerby($experiencia));
    }

    public function destroy(Experiencia $experiencia)
    {
        foreach ($experiencia->fotos as $f) {
            Imagenes::borrar($f);
        }
        Nerby::quitar($experiencia);
        $experiencia->delete();

        return redirect()->route('panel.experiencias.index')->with('ok', 'Experiencia eliminada.');
    }

    /** Manda la experiencia a Nerby para las pre-reservas; si no contesta, se avisa sin perder lo guardado */
    private function nerby(Experiencia $e): ?string
    {
        if (! Nerby::activo() || Nerby::sincronizar($e)) return null;
        return 'Se guardó, pero Nerby no respondió: las pre-reservas de esta experiencia se actualizan la próxima vez que guardes.';
    }

    public function duplicar(Experiencia $experiencia)
    {
        $copia = $experiencia->replicate();
        $copia->nombre = $experiencia->nombre . ' (copia)';
        $copia->slug = $this->slugLibre(Str::slug($copia->nombre));
        $copia->estado = 'borrador';
        $copia->destacada = false;
        $copia->save();

        return redirect()->route('panel.experiencias.edit', $copia)->with('ok', 'Copia creada como borrador.');
    }

    private function guardar(Request $request, Experiencia $e): void
    {
        $d = $request->validate([
            'nombre' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash'],
            'categoria_id' => ['nullable', 'exists:categorias,id'],
            'estado' => ['required', Rule::in(array_keys(self::ESTADOS))],
            'destacada' => ['boolean'],
            'zona' => ['required', Rule::in(array_keys(config('gde.zonas')))],
            'ubicacion' => ['nullable', 'string', 'max:160'],
            'duracion_tipo' => ['nullable', Rule::in(array_keys(config('gde.duraciones')))],
            'duracion' => ['nullable', 'string', 'max:80'],
            'horario' => ['nullable', 'string', 'max:120'],
            'edad_minima' => ['nullable', 'string', 'max:60'],
            'idiomas' => ['nullable', 'string', 'max:120'],
            'precio_desde' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'moneda' => ['required', Rule::in(['MXN', 'USD'])],
            'unidad' => ['required', Rule::in(array_keys(config('gde.unidades')))],
            'variantes' => ['nullable', 'string', 'max:3000'],
            'descripcion_corta' => ['nullable', 'string', 'max:300'],
            'descripcion' => ['nullable', 'string', 'max:20000'],
            'incluye' => ['nullable', 'string', 'max:3000'],
            'no_incluye' => ['nullable', 'string', 'max:3000'],
            'requisitos' => ['nullable', 'string', 'max:3000'],
            'recomendaciones' => ['nullable', 'string', 'max:3000'],
            'restricciones' => ['nullable', 'string', 'max:3000'],
            'cancelaciones' => ['nullable', 'string', 'max:3000'],
            'disponibilidad' => ['nullable', 'string', 'max:200'],
            'mensaje_whatsapp' => ['nullable', 'string', 'max:1000'],
            'orden' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'seo_titulo' => ['nullable', 'string', 'max:70'],
            'seo_descripcion' => ['nullable', 'string', 'max:300'],
            'foto_nueva' => ['nullable', 'image', 'max:12288'],
            'galeria_nuevas' => ['nullable', 'array', 'max:20'],
            'galeria_nuevas.*' => ['image', 'max:12288'],
            'quitar' => ['nullable', 'array'],
        ], [], ['foto_nueva' => 'foto principal', 'galeria_nuevas.*' => 'foto de la galería', 'precio_desde' => 'precio desde']);

        $lineas = fn ($t) => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $t))));
        $e->fill(collect($d)->except(['slug', 'variantes', 'incluye', 'no_incluye', 'foto_nueva', 'galeria_nuevas', 'quitar'])->all());
        $e->destacada = $request->boolean('destacada');
        $e->orden = (int) ($d['orden'] ?? 0);
        $e->incluye = $lineas($d['incluye'] ?? '');
        $e->no_incluye = $lineas($d['no_incluye'] ?? '');
        $e->variantes = array_map(function ($l) {
            [$nombre, $precio] = array_pad(array_map('trim', explode('|', $l, 2)), 2, null);

            return ['nombre' => $nombre, 'precio' => $precio !== null && $precio !== '' ? (float) preg_replace('/[^\d.]/', '', $precio) : null];
        }, $lineas($d['variantes'] ?? ''));
        $base = Str::slug(($d['slug'] ?? null) ?: $d['nombre']);
        $e->slug = $this->slugLibre($base, $e->id);

        // Fotos: quitar las marcadas, subir las nuevas.
        $quitar = (array) $request->input('quitar', []);
        $galeria = array_values(array_filter($e->galeria ?? [], function ($f) use ($quitar) {
            if (in_array($f, $quitar, true)) {
                Imagenes::borrar($f);

                return false;
            }

            return true;
        }));
        if ($e->foto && in_array($e->foto, $quitar, true)) {
            Imagenes::borrar($e->foto);
            $e->foto = null;
        }
        if ($request->hasFile('foto_nueva')) {
            Imagenes::borrar($e->foto);
            $e->foto = Imagenes::guardar($request->file('foto_nueva'), 'experiencias');
        }
        foreach ($request->file('galeria_nuevas', []) as $f) {
            $galeria[] = Imagenes::guardar($f, 'experiencias');
        }
        if (! $e->foto && $galeria) {
            $e->foto = array_shift($galeria);
        }
        $e->galeria = $galeria;
        $e->save();
    }

    private function slugLibre(string $base, ?int $excepto = null): string
    {
        $base = $base ?: 'experiencia';
        $slug = $base;
        $i = 2;
        while (Experiencia::where('slug', $slug)->when($excepto, fn ($q) => $q->whereKeyNot($excepto))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
