@extends('panel.layout')
@section('titulo', 'Páginas legales')
@section('contenido')
<div class="cabeza"><div><h1>Páginas legales</h1><p>Aviso de privacidad, términos y políticas. Se enlazan desde el pie de todas las páginas.</p></div></div>
<table class="tabla">
    <tbody>
    @foreach($paginas as $p)
        <tr><td><a class="nombre" href="{{ route('panel.paginas.edit', $p) }}">{{ $p->titulo }}</a><div class="sub">{{ url($p->slug) }}</div></td>
            <td class="sub">Actualizada {{ $p->updated_at?->locale('es')->diffForHumans() }}</td>
            <td class="acciones"><a class="boton boton--chico" href="{{ url($p->slug) }}" target="_blank" rel="noopener">Ver</a> <a class="boton boton--chico" href="{{ route('panel.paginas.edit', $p) }}">Editar</a></td></tr>
    @endforeach
    </tbody>
</table>
<p class="ayuda" style="margin-top: 16px">El aviso de privacidad debe cumplir con la Ley Federal de Protección de Datos Personales en Posesión de los Particulares. Conviene revisarlo con un abogado.</p>
@endsection
