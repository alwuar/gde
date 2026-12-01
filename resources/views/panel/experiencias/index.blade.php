@extends('panel.layout')
@section('titulo', 'Experiencias')
@section('contenido')
<div class="cabeza"><div><h1>Experiencias</h1><p>El catálogo del sitio. Las publicadas se ven en Experiencias; las destacadas, en el Inicio.</p></div>
    <a class="boton boton--primario" href="{{ route('panel.experiencias.create') }}">Nueva experiencia</a></div>
<form class="filtros" method="get">
    <nav class="pestanas" aria-label="Estado">
        <a href="{{ route('panel.experiencias.index') }}" @if($estado !== 'archivadas') aria-current="page" @endif>Activas</a>
        <a href="{{ route('panel.experiencias.index', ['estado' => 'archivadas']) }}" @if($estado === 'archivadas') aria-current="page" @endif>Archivadas ({{ $archivadas }})</a>
    </nav>
    @if($estado === 'archivadas')<input type="hidden" name="estado" value="archivadas">@endif
    <input type="search" name="q" value="{{ $buscar }}" placeholder="Buscar por nombre" aria-label="Buscar por nombre">
</form>
@if($experiencias->isEmpty())
    <div class="vacio">No hay experiencias aquí.</div>
@else
<div class="envoltura-tabla">
<table class="tabla">
    <thead><tr><th></th><th>Experiencia</th><th class="ocultar-movil">Categoría</th><th>Precio desde</th><th>Estado</th><th class="ocultar-movil">Orden</th><th></th></tr></thead>
    <tbody>
    @foreach($experiencias as $e)
        <tr>
            <td style="width: 80px">@if($e->foto)<img class="miniatura" src="{{ asset($e->foto) }}" alt="">@else<span class="miniatura"></span>@endif</td>
            <td><a class="nombre" href="{{ route('panel.experiencias.edit', $e) }}">{{ $e->nombre }}</a> @if($e->destacada)<span class="estrella" title="Destacada en el Inicio">★</span>@endif<div class="sub">{{ $e->ubicacion ?: $e->zona_nombre }}</div></td>
            <td class="ocultar-movil">{{ $e->categoria?->nombre ?? 'Sin categoría' }}</td>
            <td>{{ $e->precio_texto ?? '—' }} <span class="sub">{{ $e->unidad_nombre }}</span></td>
            <td><span class="estado estado--{{ $e->estado }}">{{ \App\Http\Controllers\Panel\ExperienciaController::ESTADOS[$e->estado] ?? $e->estado }}</span></td>
            <td class="ocultar-movil">{{ $e->orden }}</td>
            <td class="acciones">
                @if($e->estado === 'publicada')<a class="boton boton--chico" href="{{ route('experiencias.ver', $e) }}" target="_blank" rel="noopener">Ver</a>@endif
                <a class="boton boton--chico" href="{{ route('panel.experiencias.edit', $e) }}">Editar</a>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endif
@endsection
