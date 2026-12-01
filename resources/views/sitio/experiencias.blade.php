@extends('sitio.layout')
@php use App\Support\Ajustes; use App\Support\Whatsapp; @endphp
@section('titulo', 'Experiencias en Yucatán')
@section('descripcion', 'Catálogo de experiencias en Yucatán: aventura, naturaleza, cultura y costa. Filtra por zona, precio y duración y reserva por WhatsApp.')
@section('seccion', 'experiencias')
@if($f['q'] !== '' || $filtrosActivos)
    @section('canonica', route('experiencias', array_filter(['categoria' => $f['categoria']])))
@endif

@section('contenido')
<form method="get" action="{{ route('experiencias') }}">
<div class="contenedor">
    <div class="cabecera">
        <p class="miga"><a href="{{ route('inicio') }}">Inicio</a> / Experiencias</p>
        <div class="fila-titulo">
            <h1 class="t-1" style="color: var(--selva)">Experiencias en Yucatán</h1>
            <label class="buscador">
                <svg class="icono" viewBox="0 0 24 24" fill="none" stroke="#4A5640" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                <span class="sr">Buscar experiencias</span>
                <input type="search" name="q" value="{{ $f['q'] }}" placeholder="Busca cenotes, kayak, haciendas…">
            </label>
        </div>
        <nav class="pastillas" aria-label="Categorías">
            <a class="pastilla" href="{{ route('experiencias', array_filter(['q' => $f['q']])) }}" @if($f['categoria'] === '') aria-current="true" @endif>Todas</a>
            @foreach($categorias as $c)
                <a class="pastilla" href="{{ route('experiencias', array_filter(['categoria' => $c->slug, 'q' => $f['q']])) }}" @if($f['categoria'] === $c->slug) aria-current="true" @endif data-evento="uso_filtro" data-etiqueta="categoria: {{ $c->nombre }}">{{ $c->nombre }}</a>
            @endforeach
        </nav>
        @if($f['categoria'] !== '')<input type="hidden" name="categoria" value="{{ $f['categoria'] }}">@endif
    </div>

    <div class="catalogo">
        <aside id="filtros" class="filtros" aria-label="Filtros">
            <div class="filtros__cabeza"><span>Filtrar</span><button type="button" class="boton boton--borde-oscuro filtros__cerrar" data-cerrar-filtros>Cerrar</button></div>
            <fieldset>
                <legend>Ubicación</legend>
                @foreach(config('gde.zonas') as $clave => $nombre)
                    <label class="opcion"><input type="checkbox" name="zona[]" value="{{ $clave }}" @checked(in_array($clave, $f['zona']))> {{ $nombre }}</label>
                @endforeach
            </fieldset>
            @if($rangos)
            <fieldset>
                <legend>Precio</legend>
                <label class="opcion"><input type="radio" name="precio" value="" @checked($f['precio'] === '')> Cualquier precio</label>
                @foreach($rangos as $clave => $r)
                    <label class="opcion"><input type="radio" name="precio" value="{{ $clave }}" @checked($f['precio'] === $clave)> {{ $r['etiqueta'] }}</label>
                @endforeach
            </fieldset>
            @endif
            @if($duraciones)
            <fieldset>
                <legend>Duración</legend>
                @foreach($duraciones as $clave => $nombre)
                    <label class="opcion"><input type="checkbox" name="duracion[]" value="{{ $clave }}" @checked(in_array($clave, $f['duracion']))> {{ $nombre }}</label>
                @endforeach
            </fieldset>
            @endif
            <div class="filtros__acciones">
                <button type="submit" class="boton boton--selva" style="flex: 1">Ver resultados</button>
                @if($filtrosActivos)<a class="enlace" href="{{ route('experiencias', array_filter(['categoria' => $f['categoria']])) }}">Limpiar</a>@endif
            </div>
            <div class="aviso-grupo">
                <p>¿Vienen en grupo o buscan algo a la medida?</p>
                <a class="enlace" style="color: var(--crema)" href="{{ Whatsapp::numero() ? Whatsapp::enlace('Hola, somos un grupo y buscamos una experiencia a la medida en Yucatán.') : route('contacto') }}" data-evento="clic_whatsapp" data-etiqueta="catalogo-grupo" rel="noopener">Pregúntanos por WhatsApp →</a>
            </div>
        </aside>

        <div class="resultados">
            <div class="resultados__barra">
                <span><strong>{{ $experiencias->count() }}</strong> {{ $experiencias->count() === 1 ? 'experiencia' : 'experiencias' }}</span>
                <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap">
                    <button type="button" class="boton boton--borde-oscuro boton-filtrar" data-abrir-filtros>Filtrar @if($filtrosActivos)({{ $filtrosActivos }})@endif</button>
                    <label style="display: flex; gap: 8px; align-items: center">Ordenar por
                        <select name="orden" class="select">
                            <option value="recomendadas" @selected($f['orden'] === 'recomendadas')>Recomendadas</option>
                            <option value="precio" @selected($f['orden'] === 'precio')>Precio más bajo</option>
                            <option value="nombre" @selected($f['orden'] === 'nombre')>Nombre</option>
                        </select>
                    </label>
                </div>
            </div>
            @if($experiencias->isEmpty())
                <div class="vacio">
                    <p class="t-3" style="color: var(--selva)">No encontramos experiencias con esos filtros</p>
                    <p>Prueba con menos filtros o <a class="enlace" href="{{ route('experiencias') }}">mira todo el catálogo</a>.</p>
                </div>
            @else
                <div class="rejilla">
                    @foreach($experiencias as $e)
                        @include('sitio.partes.tarjeta', ['e' => $e])
                    @endforeach
                </div>
            @endif
            <p class="nota">{{ Ajustes::get('aviso_precios') }}</p>
        </div>
    </div>
</div>
</form>
@endsection
