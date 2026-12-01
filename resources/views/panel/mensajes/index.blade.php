@extends('panel.layout')
@section('titulo', 'Mensajes')
@section('contenido')
<div class="cabeza"><div><h1>Mensajes</h1><p>Lo que llega del formulario de Contacto. También se manda al correo de avisos.</p></div></div>
@if($mensajes->isEmpty())
    <div class="vacio">Aún no hay mensajes.</div>
@else
<div class="envoltura-tabla">
<table class="tabla">
    <thead><tr><th>De</th><th class="ocultar-movil">Motivo</th><th>Mensaje</th><th>Recibido</th></tr></thead>
    <tbody>
    @foreach($mensajes as $m)
        <tr @class(['no-leido' => !$m->leido_en])>
            <td><a class="nombre" href="{{ route('panel.mensajes.show', $m) }}">{{ $m->nombre }}</a><div class="sub">{{ $m->contacto }}</div></td>
            <td class="ocultar-movil">{{ $m->motivo }}</td>
            <td>{{ \Illuminate\Support\Str::limit($m->mensaje, 80) }}</td>
            <td class="sub">{{ $m->created_at->locale('es')->translatedFormat('j M, H:i') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
{{ $mensajes->links('panel.paginacion') }}
@endif
@endsection
