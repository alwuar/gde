@extends('panel.layout')
@section('titulo', 'Blog')
@section('contenido')
<div class="cabeza"><div><h1>Blog</h1><p>Artículos de «Descubriendo Yucatán». Los programados se publican solos en su fecha.</p></div>
    <a class="boton boton--primario" href="{{ route('panel.articulos.create') }}">Nuevo artículo</a></div>
<form class="filtros" method="get"><input type="search" name="q" value="{{ $buscar }}" placeholder="Buscar por título" aria-label="Buscar por título"></form>
@if($articulos->isEmpty())
    <div class="vacio">Aún no hay artículos.</div>
@else
<div class="envoltura-tabla">
<table class="tabla">
    <thead><tr><th></th><th>Artículo</th><th class="ocultar-movil">Categoría</th><th>Estado</th><th class="ocultar-movil">Publicación</th><th></th></tr></thead>
    <tbody>
    @foreach($articulos as $a)
        @php $est = $a->programado ? 'programado' : $a->estado; @endphp
        <tr>
            <td style="width: 80px">@if($a->portada)<img class="miniatura" src="{{ asset($a->portada) }}" alt="">@else<span class="miniatura"></span>@endif</td>
            <td><a class="nombre" href="{{ route('panel.articulos.edit', $a) }}">{{ $a->titulo }}</a> @if($a->destacado)<span class="estrella" title="Destacado">★</span>@endif<div class="sub">{{ $a->minutos_lectura }} min de lectura</div></td>
            <td class="ocultar-movil">{{ $a->categoria_nombre }}</td>
            <td><span class="estado estado--{{ $est }}">{{ ['publicado' => 'Publicado', 'borrador' => 'Borrador', 'programado' => 'Programado'][$est] }}</span></td>
            <td class="ocultar-movil">{{ $a->publicado_en?->locale('es')->translatedFormat('j M Y, H:i') ?? '—' }}</td>
            <td class="acciones"><a class="boton boton--chico" href="{{ route('blog.ver', $a) }}" target="_blank" rel="noopener">{{ $est === 'publicado' ? 'Ver' : 'Vista previa' }}</a> <a class="boton boton--chico" href="{{ route('panel.articulos.edit', $a) }}">Editar</a></td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endif
@endsection
