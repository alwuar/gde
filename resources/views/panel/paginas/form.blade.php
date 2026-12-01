@extends('panel.layout')
@section('titulo', $p->titulo)
@section('contenido')
<div class="cabeza"><div><div class="migas"><a href="{{ route('panel.paginas.index') }}">Páginas legales</a> /</div><h1>{{ $p->titulo }}</h1></div><a class="boton" href="{{ url($p->slug) }}" target="_blank" rel="noopener">Ver en el sitio ↗</a></div>
<form method="post" action="{{ route('panel.paginas.update', $p) }}" data-cambios style="display: flex; flex-direction: column; gap: 16px; max-width: 900px">
    @csrf @method('put')
    <label class="campo"><span>Título</span><input name="titulo" value="{{ old('titulo', $p->titulo) }}" required></label>
    <div class="campo"><span>Contenido</span>
        <input id="contenido" type="hidden" name="contenido" value="{{ old('contenido', \App\Support\Html::paraEditor($p->contenido)) }}">
        <trix-editor input="contenido" aria-label="Contenido"></trix-editor>
    </div>
    <div class="barra-guardar"><a class="boton" href="{{ route('panel.paginas.index') }}">Cancelar</a><button class="boton boton--primario" type="submit">Guardar</button></div>
</form>
@endsection
