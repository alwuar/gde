@extends('panel.layout')
@php
    $esCorreo = filter_var($m->contacto, FILTER_VALIDATE_EMAIL);
    $tel = preg_replace('/\D+/', '', $m->contacto);
    if (! $esCorreo && strlen($tel) === 10) { $tel = '52' . $tel; }
@endphp
@section('titulo', 'Mensaje de ' . $m->nombre)
@section('contenido')
<div class="cabeza"><div><div class="migas"><a href="{{ route('panel.mensajes.index') }}">Mensajes</a> /</div><h1>{{ $m->nombre }}</h1><p>{{ $m->motivo }} · {{ $m->created_at->locale('es')->translatedFormat('j \d\e F \d\e Y, H:i') }}</p></div>
    <div style="display: flex; gap: 8px; flex-wrap: wrap">
        @if($esCorreo)<a class="boton boton--primario" href="mailto:{{ $m->contacto }}?subject={{ rawurlencode('Re: tu mensaje a El guía de experiencias') }}">Responder por correo</a>
        @elseif(strlen($tel) >= 10)<a class="boton boton--primario" href="https://wa.me/{{ $tel }}" target="_blank" rel="noopener">Responder por WhatsApp</a>@endif
    </div>
</div>
<div class="tarjeta" style="max-width: 760px">
    <p class="ayuda" style="margin-top: 0">Correo o teléfono: <strong style="color: var(--tinta)">{{ $m->contacto }}</strong></p>
    <p style="white-space: pre-line; font-size: 16px; margin-bottom: 0">{{ $m->mensaje }}</p>
</div>
<form method="post" action="{{ route('panel.mensajes.destroy', $m) }}" data-confirmar="¿Eliminar este mensaje?" style="margin-top: 16px">@csrf @method('delete')<button class="boton boton--peligro" type="submit">Eliminar mensaje</button></form>
@endsection
