@extends('panel.layout')
@section('titulo', 'Categorías')
@section('contenido')
<div class="cabeza"><div><h1>Categorías</h1><p>Agrupan las experiencias en el catálogo y en el Inicio. En el Inicio se muestran las cuatro primeras que tengan experiencias publicadas.</p></div></div>
<div class="rejilla" style="gap: 12px">
    @foreach($categorias as $c)
        <form class="tarjeta" method="post" enctype="multipart/form-data" action="{{ route('panel.categorias.update', $c) }}" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end">
            @csrf @method('put')
            @if($c->foto)<img src="{{ asset($c->foto) }}" alt="" style="width: 72px; height: 96px; object-fit: cover; border-radius: 8px">@else<span style="width: 72px; height: 96px; border-radius: 8px; background: var(--arena)"></span>@endif
            <label class="campo" style="flex: 1 1 180px"><span>Nombre</span><input name="nombre" value="{{ $c->nombre }}" required></label>
            <label class="campo" style="flex: 2 1 240px"><span>Texto corto</span><input name="descripcion" value="{{ $c->descripcion }}"></label>
            <label class="campo" style="width: 90px"><span>Orden</span><input type="number" name="orden" value="{{ $c->orden }}" min="0"></label>
            <label class="campo" style="flex: 1 1 200px"><span>Foto (vertical)</span><input type="file" name="foto_nueva" accept="image/*"></label>
            <span class="ayuda" style="flex-basis: 100%; order: 9">{{ $c->experiencias_count }} {{ $c->experiencias_count === 1 ? 'experiencia' : 'experiencias' }} · {{ url('/experiencias') }}?categoria={{ $c->slug }}</span>
            <button class="boton boton--primario" type="submit">Guardar</button>
        </form>
        @if(!$c->experiencias_count)
            <form method="post" action="{{ route('panel.categorias.destroy', $c) }}" data-confirmar="¿Eliminar la categoría {{ $c->nombre }}?" style="margin: -6px 0 6px">@csrf @method('delete')<button class="boton boton--chico boton--peligro" type="submit">Eliminar {{ $c->nombre }}</button></form>
        @endif
    @endforeach
</div>
<form class="tarjeta" method="post" enctype="multipart/form-data" action="{{ route('panel.categorias.store') }}" style="margin-top: 20px; display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end">
    @csrf
    <h2 style="flex-basis: 100%; margin: 0">Nueva categoría</h2>
    <label class="campo" style="flex: 1 1 180px"><span>Nombre</span><input name="nombre" required></label>
    <label class="campo" style="flex: 2 1 240px"><span>Texto corto</span><input name="descripcion"></label>
    <label class="campo" style="flex: 1 1 200px"><span>Foto (vertical)</span><input type="file" name="foto_nueva" accept="image/*"></label>
    <button class="boton boton--primario" type="submit">Agregar</button>
</form>
@endsection
