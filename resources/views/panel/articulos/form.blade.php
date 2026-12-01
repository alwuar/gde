@extends('panel.layout')
@php $nuevo = ! $a->exists; @endphp
@section('titulo', $nuevo ? 'Nuevo artículo' : $a->titulo)
@section('contenido')
<div class="cabeza">
    <div><div class="migas"><a href="{{ route('panel.articulos.index') }}">Blog</a> /</div><h1>{{ $nuevo ? 'Nuevo artículo' : $a->titulo }}</h1></div>
    @unless($nuevo)<a class="boton" href="{{ route('blog.ver', $a) }}" target="_blank" rel="noopener">{{ $a->estado === 'publicado' && !$a->programado ? 'Ver en el sitio' : 'Vista previa' }} ↗</a>@endunless
</div>
<form class="formulario" method="post" enctype="multipart/form-data" action="{{ $nuevo ? route('panel.articulos.store') : route('panel.articulos.update', $a) }}" data-cambios>
    @csrf @unless($nuevo) @method('put') @endunless
    <div class="formulario__principal">
        <section class="tarjeta">
            <div class="campos">
                <label class="campo ancho"><span>Título</span><input name="titulo" value="{{ old('titulo', $a->titulo) }}" required maxlength="160" @error('titulo') aria-invalid="true" @enderror></label>
                <label class="campo ancho"><span>Resumen</span><textarea name="resumen" rows="2" maxlength="400" data-contar="160">{{ old('resumen', $a->resumen) }}</textarea><span class="ayuda">Aparece bajo el título y en las tarjetas del blog.</span></label>
            </div>
        </section>
        <section class="tarjeta">
            <h2>Contenido</h2>
            <input id="contenido" type="hidden" name="contenido" value="{{ old('contenido', \App\Support\Html::paraEditor($a->contenido)) }}">
            <trix-editor input="contenido" aria-label="Contenido del artículo"></trix-editor>
            <p class="ayuda" style="margin-bottom: 0">Usa <strong>Título</strong> (TT) para cada sección: arman el índice del artículo. Una <strong>cita</strong> («) se muestra como «Consejo del guía». Arrastra fotos al texto para insertarlas. Para enlazar una experiencia, selecciona el texto y pega su dirección.</p>
        </section>
        <section class="tarjeta">
            <h2>Buscadores</h2>
            <div class="campos">
                <label class="campo"><span>Dirección (URL)</span><input name="slug" value="{{ old('slug', $a->slug) }}" placeholder="se crea con el título"><span class="ayuda">{{ url('/blog') }}/…</span></label>
                <label class="campo"><span>Título para buscadores</span><input name="seo_titulo" value="{{ old('seo_titulo', $a->seo_titulo) }}" maxlength="70" data-contar="60"></label>
                <label class="campo ancho"><span>Descripción para buscadores</span><textarea name="seo_descripcion" rows="2" maxlength="300" data-contar="155">{{ old('seo_descripcion', $a->seo_descripcion) }}</textarea></label>
                <div class="ancho serp" data-serp><div class="serp__url">{{ parse_url(url('/'), PHP_URL_HOST) }} › blog</div><div class="serp__titulo"></div><div class="serp__desc"></div></div>
            </div>
        </section>
    </div>
    <div class="formulario__lateral">
        <section class="tarjeta">
            <h2>Publicación</h2>
            <div style="display: flex; flex-direction: column; gap: 12px">
                <label class="campo"><span>Estado</span><select name="estado"><option value="borrador" @selected(old('estado', $a->estado) === 'borrador')>Borrador</option><option value="publicado" @selected(old('estado', $a->estado) === 'publicado')>Publicado</option></select></label>
                <label class="campo"><span>Fecha de publicación</span><input type="datetime-local" name="publicado_en" value="{{ old('publicado_en', $a->publicado_en?->format('Y-m-d\TH:i')) }}"><span class="ayuda">Si pones una fecha futura, se publica sola ese día. Vacía = ahora.</span></label>
                <label class="campo"><span>Categoría</span><select name="categoria">@foreach(config('gde.categorias_blog') as $k => $v)<option value="{{ $k }}" @selected(old('categoria', $a->categoria) === $k)>{{ $v }}</option>@endforeach</select></label>
                <label class="campo"><span>Autor</span><input name="autor" value="{{ old('autor', $a->autor) }}"></label>
                <label class="casilla"><input type="checkbox" name="destacado" value="1" @checked(old('destacado', $a->destacado))> Destacado en el blog</label>
            </div>
        </section>
        <section class="tarjeta">
            <h2>Portada</h2>
            @if($a->portada)<img class="vista-previa" src="{{ asset($a->portada) }}" alt="" style="margin-bottom: 10px"><label class="casilla" style="margin-bottom: 10px"><input type="checkbox" name="quitar_portada" value="1"> Quitar portada</label>@endif
            <div class="subir"><input type="file" name="portada_nueva" accept="image/*" data-previa="#previa-portada"><img id="previa-portada" class="vista-previa" hidden alt=""></div>
            <label class="campo" style="margin-top: 10px"><span>Texto alternativo</span><input name="portada_alt" value="{{ old('portada_alt', $a->portada_alt) }}" placeholder="Qué se ve en la foto"><span class="ayuda">Ayuda al SEO y a la accesibilidad.</span></label>
        </section>
        <section class="tarjeta">
            <h2>Experiencias relacionadas</h2>
            <p class="ayuda" style="margin-top: 0">Se recomiendan al final del artículo; la primera aparece también al costado.</p>
            <div class="opciones">
                @foreach($experiencias as $e)
                    <label class="casilla"><input type="checkbox" name="experiencias[]" value="{{ $e->id }}" @checked(in_array($e->id, old('experiencias', $relacionadas)))> {{ $e->nombre }}@if($e->estado !== 'publicada') <span class="ayuda">({{ $e->estado }})</span>@endif</label>
                @endforeach
            </div>
        </section>
    </div>
    <div class="barra-guardar">
        <span class="ayuda">{{ $nuevo ? '' : 'Última edición: ' . $a->updated_at?->locale('es')->diffForHumans() }}</span>
        <a class="boton" href="{{ route('panel.articulos.index') }}">Cancelar</a>
        <button class="boton boton--primario" type="submit">{{ $nuevo ? 'Crear artículo' : 'Guardar cambios' }}</button>
    </div>
</form>
@unless($nuevo)
<form method="post" action="{{ route('panel.articulos.destroy', $a) }}" data-confirmar="¿Eliminar este artículo? No se puede deshacer." style="margin-top: 16px">@csrf @method('delete')<button class="boton boton--peligro" type="submit">Eliminar artículo</button></form>
@endunless
@endsection
