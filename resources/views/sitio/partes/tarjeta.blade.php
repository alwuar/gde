{{-- Tarjeta del catálogo. $e = Experiencia --}}
<article class="tarjeta">
    <a class="tarjeta__foto" href="{{ route('experiencias.ver', $e) }}" tabindex="-1" aria-hidden="true">
        @if($e->foto)<img src="{{ asset($e->foto) }}" alt="" loading="lazy" width="600" height="450">@endif
        @if($e->categoria)<span class="insignia">{{ $e->categoria->nombre }}</span>@endif
    </a>
    <span class="tarjeta__lugar">{{ $e->ubicacion ?: $e->zona_nombre }}@if($e->duracion_texto) · {{ $e->duracion_texto }}@endif</span>
    <h2 class="tarjeta__nombre"><a href="{{ route('experiencias.ver', $e) }}">{{ $e->nombre }}</a></h2>
    <div class="tarjeta__pie">
        @if($e->precio_texto)
            <span class="precio">Desde <strong>{{ $e->precio_texto }}</strong><span class="tarjeta__unidad">{{ $e->unidad_nombre }}</span></span>
        @else
            <span class="precio">Precio a consultar</span>
        @endif
        <a class="boton boton--borde-oscuro" href="{{ route('experiencias.ver', $e) }}">Ver experiencia</a>
    </div>
</article>
