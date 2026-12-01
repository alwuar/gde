@extends('panel.layout')
@section('titulo', 'Ajustes')
@section('contenido')
<div class="cabeza"><div><h1>Ajustes</h1><p>Datos de contacto, textos del Inicio, catálogo y analítica.</p></div></div>
<nav class="pestanas-ajustes" aria-label="Secciones de ajustes">
    @foreach($secciones as $clave => [$titulo])
        <a href="{{ route('panel.ajustes', $clave) }}" @if($clave === $seccion) aria-current="page" @endif>{{ $titulo }}</a>
    @endforeach
</nav>
<form class="tarjeta" method="post" enctype="multipart/form-data" action="{{ route('panel.ajustes.update', $seccion) }}" style="max-width: 820px; display: flex; flex-direction: column; gap: 18px" data-cambios>
    @csrf @method('put')
    <h2 style="margin: 0">{{ $secciones[$seccion][0] }}</h2>
    @foreach($secciones[$seccion][1] as [$clave, $etiqueta, $tipo, $ayuda])
        <label class="campo"><span>{{ $etiqueta }}</span>
            @if($tipo === 'textarea')
                <textarea name="{{ $clave }}" rows="3" @error($clave) aria-invalid="true" @enderror>{{ old($clave, $valores[$clave] ?? '') }}</textarea>
            @elseif($tipo === 'foto')
                @if(!empty($valores[$clave]))<img class="vista-previa" src="{{ asset($valores[$clave]) }}" alt="" style="max-width: 360px">@endif
                <input type="file" name="{{ $clave }}" accept="image/*" data-previa="#previa-{{ $clave }}">
                <img id="previa-{{ $clave }}" class="vista-previa" hidden alt="" style="max-width: 360px">
            @else
                <input type="{{ $tipo === 'tel' ? 'text' : $tipo }}" name="{{ $clave }}" value="{{ old($clave, $valores[$clave] ?? '') }}" @if($tipo === 'tel') inputmode="tel" @endif @error($clave) aria-invalid="true" @enderror>
            @endif
            @error($clave)<span class="error">{{ $message }}</span>@enderror
            @if($ayuda)<span class="ayuda">{{ $ayuda }}</span>@endif
        </label>
    @endforeach
    <div><button class="boton boton--primario" type="submit">Guardar</button></div>
</form>
@endsection
