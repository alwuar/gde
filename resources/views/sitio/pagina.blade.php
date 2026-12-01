@extends('sitio.layout')
@section('titulo', $p->titulo)
@section('descripcion', $p->titulo . ' de El guía de experiencias.')
@section('contenido')
<div class="legal">
    <h1 class="t-1" style="color: var(--selva); margin-bottom: 32px">{{ $p->titulo }}</h1>
    <div class="prosa" style="max-width: none">{!! $contenido !!}</div>
    <p class="nota" style="margin-top: 32px">Última actualización: {{ $p->updated_at?->locale('es')->translatedFormat('j \d\e F \d\e Y') }}</p>
</div>
@endsection
