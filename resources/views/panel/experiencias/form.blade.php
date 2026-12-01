@extends('panel.layout')
@php
    $nueva = ! $e->exists;
    $lineas = fn ($arr) => implode("\n", $arr ?? []);
    $variantes = implode("\n", array_map(fn ($v) => $v['nombre'] . (isset($v['precio']) && $v['precio'] !== null ? ' | ' . rtrim(rtrim(number_format((float) $v['precio'], 2, '.', ''), '0'), '.') : ''), $e->variantes ?? []));
    $err = fn ($c) => $errors->has($c) ? 'aria-invalid=true' : '';
@endphp
@section('titulo', $nueva ? 'Nueva experiencia' : $e->nombre)
@section('contenido')
<div class="cabeza">
    <div><div class="migas"><a href="{{ route('panel.experiencias.index') }}">Experiencias</a> /</div><h1>{{ $nueva ? 'Nueva experiencia' : $e->nombre }}</h1></div>
    @unless($nueva)
        <div style="display: flex; gap: 8px; flex-wrap: wrap">
            <a class="boton" href="{{ route('experiencias.ver', $e) }}" target="_blank" rel="noopener">{{ $e->estado === 'publicada' ? 'Ver en el sitio' : 'Vista previa' }} ↗</a>
            <form method="post" action="{{ route('panel.experiencias.duplicar', $e) }}">@csrf<button class="boton" type="submit">Duplicar</button></form>
        </div>
    @endunless
</div>

<form class="formulario" method="post" enctype="multipart/form-data" action="{{ $nueva ? route('panel.experiencias.store') : route('panel.experiencias.update', $e) }}" data-cambios>
    @csrf @unless($nueva) @method('put') @endunless
    <div class="formulario__principal">
        <section class="tarjeta">
            <h2>Datos principales</h2>
            <div class="campos">
                <label class="campo ancho"><span>Nombre comercial</span><input name="nombre" value="{{ old('nombre', $e->nombre) }}" required maxlength="160" {{ $err('nombre') }}>@error('nombre')<span class="error">{{ $message }}</span>@enderror</label>
                <label class="campo"><span>Categoría</span><select name="categoria_id"><option value="">Sin categoría</option>@foreach($categorias as $c)<option value="{{ $c->id }}" @selected(old('categoria_id', $e->categoria_id) == $c->id)>{{ $c->nombre }}</option>@endforeach</select></label>
                <label class="campo"><span>Zona (para el filtro)</span><select name="zona">@foreach(config('gde.zonas') as $k => $v)<option value="{{ $k }}" @selected(old('zona', $e->zona) === $k)>{{ $v }}</option>@endforeach</select></label>
                <label class="campo"><span>Ubicación que se muestra</span><input name="ubicacion" value="{{ old('ubicacion', $e->ubicacion) }}" placeholder="Ejemplo: Cuzamá, Yucatán"></label>
                <label class="campo"><span>Idiomas</span><input name="idiomas" value="{{ old('idiomas', $e->idiomas) }}" placeholder="Español, inglés"></label>
                <label class="campo ancho"><span>Descripción corta</span><textarea name="descripcion_corta" rows="2" maxlength="300" data-contar="160">{{ old('descripcion_corta', $e->descripcion_corta) }}</textarea><span class="ayuda">Una o dos frases. Se usa en buscadores y al compartir.</span></label>
                <label class="campo ancho"><span>Descripción completa</span><textarea name="descripcion" rows="8">{{ old('descripcion', $e->descripcion) }}</textarea><span class="ayuda">Deja una línea en blanco entre párrafos.</span></label>
            </div>
        </section>

        <section class="tarjeta">
            <h2>Duración y horario</h2>
            <div class="campos campos--3">
                <label class="campo"><span>Tipo de duración</span><select name="duracion_tipo"><option value="">Sin dato</option>@foreach(config('gde.duraciones') as $k => $v)<option value="{{ $k }}" @selected(old('duracion_tipo', $e->duracion_tipo) === $k)>{{ $v }}</option>@endforeach</select><span class="ayuda">Para el filtro de duración.</span></label>
                <label class="campo"><span>Duración que se muestra</span><input name="duracion" value="{{ old('duracion', $e->duracion) }}" placeholder="5 horas"></label>
                <label class="campo"><span>Horario</span><input name="horario" value="{{ old('horario', $e->horario) }}" placeholder="8:00 y 13:00"></label>
                <label class="campo"><span>Edad mínima</span><input name="edad_minima" value="{{ old('edad_minima', $e->edad_minima) }}" placeholder="12 años"></label>
                <label class="campo" style="grid-column: span 2"><span>Disponibilidad</span><input name="disponibilidad" value="{{ old('disponibilidad', $e->disponibilidad) }}" placeholder="Todos los días. Se confirma por WhatsApp."></label>
            </div>
        </section>

        <section class="tarjeta">
            <h2>Precio</h2>
            <div class="campos campos--3">
                <label class="campo"><span>Precio desde</span><input type="number" name="precio_desde" min="0" step="1" value="{{ old('precio_desde', $e->precio_desde !== null ? (float) $e->precio_desde : '') }}" {{ $err('precio_desde') }}><span class="ayuda">Vacío = «Precio a consultar».</span></label>
                <label class="campo"><span>Moneda</span><select name="moneda"><option @selected(old('moneda', $e->moneda) === 'MXN')>MXN</option><option @selected(old('moneda', $e->moneda) === 'USD')>USD</option></select></label>
                <label class="campo"><span>Se cobra</span><select name="unidad">@foreach(config('gde.unidades') as $k => $v)<option value="{{ $k }}" @selected(old('unidad', $e->unidad) === $k)>{{ ucfirst($v) }}</option>@endforeach</select></label>
                <label class="campo ancho"><span>Variantes y extras</span><textarea name="variantes" rows="3" placeholder="Cuatrimoto doble | 1800&#10;Transporte desde Mérida | 350">{{ old('variantes', $variantes) }}</textarea><span class="ayuda">Una por línea: nombre | precio. El precio es opcional.</span></label>
            </div>
        </section>

        <section class="tarjeta">
            <h2>Qué incluye y condiciones</h2>
            <div class="campos">
                <label class="campo"><span>Qué incluye</span><textarea name="incluye" rows="6">{{ old('incluye', $lineas($e->incluye)) }}</textarea><span class="ayuda">Una cosa por línea.</span></label>
                <label class="campo"><span>No incluye</span><textarea name="no_incluye" rows="6">{{ old('no_incluye', $lineas($e->no_incluye)) }}</textarea><span class="ayuda">Una cosa por línea.</span></label>
                <label class="campo"><span>Requisitos</span><textarea name="requisitos" rows="3">{{ old('requisitos', $e->requisitos) }}</textarea></label>
                <label class="campo"><span>Recomendaciones</span><textarea name="recomendaciones" rows="3">{{ old('recomendaciones', $e->recomendaciones) }}</textarea></label>
                <label class="campo"><span>Restricciones</span><textarea name="restricciones" rows="3">{{ old('restricciones', $e->restricciones) }}</textarea></label>
                <label class="campo"><span>Cambios y cancelaciones</span><textarea name="cancelaciones" rows="3">{{ old('cancelaciones', $e->cancelaciones) }}</textarea></label>
            </div>
        </section>

        <section class="tarjeta">
            <h2>WhatsApp</h2>
            <label class="campo"><span>Mensaje propio (opcional)</span><textarea name="mensaje_whatsapp" rows="5" placeholder="{{ \App\Support\Whatsapp::mensajeReserva($e->nombre ?: 'Nombre de la experiencia') }}">{{ old('mensaje_whatsapp', $e->mensaje_whatsapp) }}</textarea><span class="ayuda">Si lo dejas vacío se usa el mensaje de reservación con el nombre de la experiencia (el que aparece de ejemplo).</span></label>
        </section>

        <section class="tarjeta">
            <h2>Buscadores</h2>
            <div class="campos">
                <label class="campo"><span>Dirección (URL)</span><input name="slug" value="{{ old('slug', $e->slug) }}" placeholder="se crea con el nombre" {{ $err('slug') }}><span class="ayuda">{{ url('/experiencias') }}/…</span></label>
                <label class="campo"><span>Título para buscadores</span><input name="seo_titulo" value="{{ old('seo_titulo', $e->seo_titulo) }}" maxlength="70" data-contar="60"></label>
                <label class="campo ancho"><span>Descripción para buscadores</span><textarea name="seo_descripcion" rows="2" maxlength="300" data-contar="155">{{ old('seo_descripcion', $e->seo_descripcion) }}</textarea><span class="ayuda">Si lo dejas vacío se usa la descripción corta.</span></label>
                <div class="ancho serp" data-serp><div class="serp__url">{{ parse_url(url('/'), PHP_URL_HOST) }} › experiencias</div><div class="serp__titulo"></div><div class="serp__desc"></div></div>
            </div>
        </section>
    </div>

    <div class="formulario__lateral">
        <section class="tarjeta">
            <h2>Publicación</h2>
            <div style="display: flex; flex-direction: column; gap: 12px">
                <label class="campo"><span>Estado</span><select name="estado">@foreach(\App\Http\Controllers\Panel\ExperienciaController::ESTADOS as $k => $v)<option value="{{ $k }}" @selected(old('estado', $e->estado) === $k)>{{ $v }}</option>@endforeach</select><span class="ayuda">Borrador y Archivada no se ven en el sitio.</span></label>
                <label class="casilla"><input type="checkbox" name="destacada" value="1" @checked(old('destacada', $e->destacada))> Destacar en el Inicio</label>
                <label class="campo"><span>Orden</span><input type="number" name="orden" min="0" value="{{ old('orden', $e->orden ?? 0) }}"><span class="ayuda">Las de número menor aparecen primero.</span></label>
            </div>
        </section>
        <section class="tarjeta">
            <h2>Fotos</h2>
            @if($e->fotos)
                <div class="fotos" style="margin-bottom: 12px">
                    @foreach($e->fotos as $i => $f)
                        <div @class(['foto', 'foto--principal' => $i === 0])><img src="{{ asset($f) }}" alt=""><label><input type="checkbox" name="quitar[]" value="{{ $f }}"> Quitar</label></div>
                    @endforeach
                </div>
            @endif
            <div class="subir" style="margin-bottom: 10px"><span class="ayuda"><strong>{{ $e->foto ? 'Cambiar foto principal' : 'Foto principal' }}</strong> · horizontal, real y nítida.</span><input type="file" name="foto_nueva" accept="image/*" data-previa="#previa-principal"><img id="previa-principal" class="vista-previa" hidden alt=""></div>
            <div class="subir"><span class="ayuda"><strong>Agregar a la galería</strong> · puedes elegir varias.</span><input type="file" name="galeria_nuevas[]" accept="image/*" multiple></div>
            <p class="ayuda" style="margin: 10px 0 0">Se reducen y optimizan solas al subirlas.</p>
        </section>
    </div>

    <div class="barra-guardar">
        <span class="ayuda">{{ $nueva ? 'Se guarda como la dejes en Estado.' : 'Última edición: ' . $e->updated_at?->locale('es')->diffForHumans() }}</span>
        <a class="boton" href="{{ route('panel.experiencias.index') }}">Cancelar</a>
        <button class="boton boton--primario" type="submit">{{ $nueva ? 'Crear experiencia' : 'Guardar cambios' }}</button>
    </div>
</form>
@unless($nueva)
<form method="post" action="{{ route('panel.experiencias.destroy', $e) }}" data-confirmar="¿Eliminar «{{ $e->nombre }}» y sus fotos? No se puede deshacer." style="margin-top: 16px">
    @csrf @method('delete')<button class="boton boton--peligro" type="submit">Eliminar experiencia</button>
</form>
@endunless
@endsection
