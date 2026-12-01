@extends('panel.layout')
@section('titulo', 'Resumen')
@section('contenido')
<div class="cabeza"><div><h1>Resumen</h1><p>Lo que pasa en el sitio de un vistazo.</p></div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap"><a class="boton" href="{{ route('panel.articulos.create') }}">Nuevo artículo</a><a class="boton boton--primario" href="{{ route('panel.experiencias.create') }}">Nueva experiencia</a></div>
</div>
@if($pendientes)
<div class="tarjeta" style="margin-bottom: 16px; border-left: 4px solid var(--dorado)">
    <h2>Para dejar listo el sitio</h2>
    <ul class="lista-simple">
        @foreach($pendientes as [$texto, $url])<li><span>{{ $texto }}</span><a class="boton boton--chico" href="{{ $url }}">Ir</a></li>@endforeach
    </ul>
</div>
@endif
<div class="rejilla rejilla--4" style="margin-bottom: 16px">
    <a class="tarjeta" style="text-decoration: none; color: inherit" href="{{ route('panel.experiencias.index') }}"><div class="cifra">{{ $experiencias }}</div><div class="cifra-texto">Experiencias publicadas</div></a>
    <a class="tarjeta" style="text-decoration: none; color: inherit" href="{{ route('panel.experiencias.index') }}"><div class="cifra">{{ $borradores }}</div><div class="cifra-texto">Experiencias en borrador</div></a>
    <a class="tarjeta" style="text-decoration: none; color: inherit" href="{{ route('panel.articulos.index') }}"><div class="cifra">{{ $articulos }}</div><div class="cifra-texto">Artículos publicados</div></a>
    <a class="tarjeta" style="text-decoration: none; color: inherit" href="{{ route('panel.mensajes.index') }}"><div class="cifra">{{ $sinLeer }}</div><div class="cifra-texto">Mensajes sin leer</div></a>
</div>
<div class="tarjeta">
    <h2>Últimos mensajes</h2>
    @if($mensajes->isEmpty())
        <p class="ayuda" style="margin: 0">Aún no llegan mensajes del formulario de contacto.</p>
    @else
        <ul class="lista-simple">
            @foreach($mensajes as $m)
                <li @class(['no-leido' => !$m->leido_en])><span><a class="nombre" href="{{ route('panel.mensajes.show', $m) }}" style="text-decoration: none; color: inherit; font-weight: 700">{{ $m->nombre }}</a> <span class="ayuda">· {{ $m->motivo }}</span></span><span class="ayuda">{{ $m->created_at->locale('es')->diffForHumans() }}</span></li>
            @endforeach
        </ul>
    @endif
</div>
<p class="ayuda" style="margin-top: 16px">Las visitas, los clics en WhatsApp y el uso de filtros se ven en Google Analytics.</p>
@endsection
