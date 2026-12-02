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
    @if($seccion === 'inicio')
        <p class="ayuda" style="margin: -8px 0 0">Cada texto de la página de inicio, en el orden en que aparecen. Si dejas uno vacío, vuelve el texto de ejemplo (el que se ve en gris).</p>
        <nav style="display: flex; flex-wrap: wrap; gap: 6px" aria-label="Ir a una parte del Inicio">
            @foreach(collect($secciones[$seccion][1])->where(2, 'grupo') as $g)
                <a class="pastilla-ajuste" href="#g-{{ \Illuminate\Support\Str::slug($g[1]) }}" style="font-size: 13px; padding: 5px 11px; border: 1px solid var(--beige); border-radius: 999px; text-decoration: none; color: inherit">{{ $g[1] }}</a>
            @endforeach
        </nav>
    @endif
    @foreach($secciones[$seccion][1] as [$clave, $etiqueta, $tipo, $ayuda])
        @if($tipo === 'grupo')
            <div class="grupo-ajustes" id="g-{{ \Illuminate\Support\Str::slug($etiqueta) }}" style="scroll-margin-top: 20px; {{ $loop->first ? '' : 'border-top: 1px solid var(--beige); padding-top: 22px; margin-top: 6px' }}">
                <h3 style="margin: 0; font-size: 17px">{{ $etiqueta }}</h3>
                @if($ayuda)<p class="ayuda" style="margin: 4px 0 0">{{ $ayuda }}</p>@endif
            </div>
            @continue
        @endif
        @php $original = \App\Support\Ajustes::DEFAULTS[$clave] ?? ''; @endphp
        <label class="campo"><span>{{ $etiqueta }}</span>
            @if($tipo === 'textarea')
                <textarea name="{{ $clave }}" rows="3" placeholder="{{ $original }}" @error($clave) aria-invalid="true" @enderror>{{ old($clave, $valores[$clave] ?? '') }}</textarea>
            @elseif($tipo === 'foto')
                @if(!empty($valores[$clave]))<img class="vista-previa" src="{{ asset($valores[$clave]) }}" alt="" style="max-width: 360px">@endif
                <input type="file" name="{{ $clave }}" accept="image/*" data-previa="#previa-{{ $clave }}">
                <img id="previa-{{ $clave }}" class="vista-previa" hidden alt="" style="max-width: 360px">
            @else
                <input type="{{ $tipo === 'tel' ? 'text' : $tipo }}" name="{{ $clave }}" value="{{ old($clave, $valores[$clave] ?? '') }}" placeholder="{{ $original }}" @if($tipo === 'tel') inputmode="tel" @endif @error($clave) aria-invalid="true" @enderror>
            @endif
            @error($clave)<span class="error">{{ $message }}</span>@enderror
            @if($ayuda)<span class="ayuda">{{ $ayuda }}</span>@endif
        </label>
    @endforeach
    <div style="display: flex; gap: 10px; flex-wrap: wrap; position: sticky; bottom: 0; z-index: 2; background: var(--blanco); padding: 12px 0; border-top: 1px solid var(--beige)"><button class="boton boton--primario" type="submit">Guardar</button>
        @if($seccion === 'inicio')<a class="boton" href="{{ route('inicio') }}" target="_blank" rel="noopener">Ver el Inicio</a>@endif</div>
</form>
@endsection
