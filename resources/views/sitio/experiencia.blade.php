@extends('sitio.layout')
@php use App\Support\Ajustes; use App\Support\Whatsapp; $fotos = $e->fotos; $n = count($fotos); @endphp
@section('titulo', $e->seo_titulo ?: $e->nombre . ' en ' . ($e->ubicacion ?: 'Yucatán'))
@section('descripcion', (string) ($e->seo_descripcion ?: $e->descripcion_corta))
@section('imagen', $e->foto ? asset($e->foto) : '')
@section('seccion', 'experiencias')
@section('clase_body', 'con-barra-reserva')
@if($e->estado !== 'publicada') @section('noindex', '1') @endif

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => array_values(array_filter([
        [
            '@type' => 'TouristTrip',
            'name' => $e->nombre,
            'description' => $e->descripcion_corta,
            'image' => array_map(fn ($f) => asset($f), $fotos),
            'touristType' => $e->categoria?->nombre,
            'url' => route('experiencias.ver', $e),
            'provider' => ['@type' => 'TravelAgency', 'name' => 'El guía de experiencias', 'url' => url('/')],
            'offers' => $e->precio_desde ? ['@type' => 'Offer', 'price' => (float) $e->precio_desde, 'priceCurrency' => $e->moneda, 'availability' => 'https://schema.org/InStock', 'url' => route('experiencias.ver', $e)] : null,
        ],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => route('inicio')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Experiencias', 'item' => route('experiencias')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $e->nombre, 'item' => route('experiencias.ver', $e)],
        ]],
    ])),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script>window.gdeEventos = [['ver_experiencia', { experiencia: @json($e->nombre) }]];</script>
@endpush

@section('contenido')
<div class="contenedor">
    <div class="cabecera" style="padding-bottom: 24px">
        <p class="miga"><a href="{{ route('inicio') }}">Inicio</a> / <a href="{{ route('experiencias') }}">Experiencias</a>@if($e->categoria) / <a href="{{ route('experiencias', ['categoria' => $e->categoria->slug]) }}">{{ $e->categoria->nombre }}</a>@endif</p>
        <div class="fila-titulo">
            <div style="display: flex; flex-direction: column; gap: 12px">
                @if($e->categoria)<span class="insignia" style="position: static; align-self: flex-start; background: var(--selva); color: var(--crema)">{{ $e->categoria->nombre }}</span>@endif
                <h1 class="t-1" style="color: var(--selva)">{{ $e->nombre }}</h1>
                <p style="margin: 0; font-weight: 600; color: var(--olivo-texto)">{{ $e->ubicacion ?: $e->zona_nombre }}@if($e->duracion_texto) · {{ $e->duracion_texto }}@endif</p>
            </div>
            <button type="button" class="boton boton--borde-oscuro" data-compartir aria-label="Compartir esta experiencia">Compartir</button>
        </div>
    </div>

    @if($n)
    <div class="galeria galeria--{{ $n >= 5 ? 'n' : $n }}" style="position: relative">
        @foreach(array_slice($fotos, 0, 5) as $i => $foto)
            <button type="button" data-foto="{{ asset($foto) }}" data-alt="{{ $e->nombre }}" aria-label="Ver foto {{ $i + 1 }} de {{ $n }}" @class(['galeria__todas' => $i === min($n, 5) - 1 && $n > 1])>
                <img src="{{ asset($foto) }}" alt="{{ $i === 0 ? $e->nombre : '' }}" @if($i) loading="lazy" @endif>
                @if($i === min($n, 5) - 1 && $n > 1)<span>Ver {{ $n }} fotos</span>@endif
                @if($i === 0 && $n > 1)<span class="galeria__contador">1 / {{ $n }}</span>@endif
            </button>
        @endforeach
        @foreach(array_slice($fotos, 5) as $foto)<span hidden data-foto="{{ asset($foto) }}"></span>@endforeach
    </div>
    @endif

    <div class="ficha">
        <div class="ficha__cuerpo">
            <div class="datos">
                @if($e->duracion_texto)<div class="dato"><span>Duración</span><strong>{{ $e->duracion_texto }}</strong></div>@endif
                @if($e->horario)<div class="dato"><span>Horario</span><strong>{{ $e->horario }}</strong></div>@endif
                @if($e->edad_minima)<div class="dato"><span>Edad mínima</span><strong>{{ $e->edad_minima }}</strong></div>@endif
                @if($e->idiomas)<div class="dato"><span>Idiomas</span><strong>{{ $e->idiomas }}</strong></div>@endif
            </div>
            <section>
                <h2 class="t-3" style="color: var(--selva); margin-bottom: 12px">La experiencia</h2>
                @foreach(preg_split("/\n\s*\n/", trim((string) $e->descripcion)) as $parrafo)
                    <p>{!! nl2br(e($parrafo)) !!}</p>
                @endforeach
            </section>
            @if($e->incluye || $e->no_incluye)
            <div class="listas">
                @if($e->incluye)<div class="caja"><h3>Qué incluye</h3><ul>@foreach($e->incluye as $x)<li>{{ $x }}</li>@endforeach</ul></div>@endif
                @if($e->no_incluye)<div class="caja"><h3>No incluye</h3><ul>@foreach($e->no_incluye as $x)<li>{{ $x }}</li>@endforeach</ul></div>@endif
            </div>
            @endif
            @php $secciones = array_filter(['Requisitos' => $e->requisitos, 'Recomendaciones' => $e->recomendaciones, 'Restricciones' => $e->restricciones, 'Cambios y cancelaciones' => $e->cancelaciones]); @endphp
            @if($secciones)
            <section>
                <h2 class="t-3" style="color: var(--selva); margin-bottom: 12px">Antes de reservar</h2>
                <div class="acordeon">
                    @foreach($secciones as $titulo => $texto)
                        <details @if($loop->first) open @endif><summary>{{ $titulo }}</summary><p>{{ $texto }}</p></details>
                    @endforeach
                </div>
            </section>
            @endif
            @foreach($articulos as $a)
                <a class="relacionado" href="{{ route('blog.ver', $a) }}">
                    @if($a->portada)<img src="{{ asset($a->portada) }}" alt="" loading="lazy">@endif
                    <span><span class="meta">Del blog</span><br><span class="serif" style="font-size: 22px">{{ $a->titulo }}</span></span>
                </a>
            @endforeach
        </div>

        <aside class="reserva" id="reservar">
            @if($e->precio_texto)
                <div><span style="color: var(--olivo-texto)">Desde</span><br><span class="reserva__precio">{{ $e->precio_texto }}</span> {{ $e->moneda }} {{ $e->unidad_nombre }}</div>
            @else
                <div class="reserva__precio" style="font-size: 30px">Precio a consultar</div>
            @endif
            @if($e->variantes)
                <ul>@foreach($e->variantes as $v)<li>{{ $v['nombre'] }}@if(!empty($v['precio'])): ${{ number_format((float) $v['precio']) }}@endif</li>@endforeach</ul>
            @endif
            <p class="reserva__aviso">Disponibilidad: {{ rtrim($e->disponibilidad ?: 'se confirma por WhatsApp', '.') }}.</p>
            <a class="boton boton--selva boton--grande" href="{{ $e->enlace_whatsapp }}" data-evento="solicitar_reservacion" data-etiqueta="{{ $e->nombre }}" rel="noopener">@include('sitio.partes.icono-wa') Solicitar reservación</a>
            <div class="reserva__mensaje">
                <p><strong>Así llega tu mensaje:</strong></p>
                <blockquote>{{ $e->mensaje_whatsapp ?: Whatsapp::mensajeReserva($e->nombre) }}</blockquote>
            </div>
            <p class="nota">Sin pago en línea. Confirmamos el precio final antes de cerrar.</p>
        </aside>
    </div>
</div>

@if($similares->isNotEmpty())
<section class="franja">
    <div class="contenedor franja__interior">
        <h2 class="t-3" style="color: var(--selva)">También te puede gustar</h2>
        <div class="rejilla-4">
            @foreach($similares as $s)
                <a class="mini" href="{{ route('experiencias.ver', $s) }}">
                    @if($s->foto)<img src="{{ asset($s->foto) }}" alt="" loading="lazy" width="400" height="300">@endif
                    <span class="mini__nombre">{{ $s->nombre }}</span>
                    @if($s->precio_texto)<span class="precio">Desde <strong style="font-size: 16px">{{ $s->precio_texto }}</strong> {{ $s->unidad_nombre }}</span>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<div class="barra-reserva">
    <div>@if($e->precio_texto)Desde<br><strong>{{ $e->precio_texto }}</strong> {{ $e->unidad_nombre }}@else Precio a consultar @endif</div>
    <a class="boton boton--selva" href="{{ $e->enlace_whatsapp }}" data-evento="solicitar_reservacion" data-etiqueta="{{ $e->nombre }}" rel="noopener">@include('sitio.partes.icono-wa') Solicitar reservación</a>
</div>

<dialog id="visor" class="visor" aria-label="Fotos de {{ $e->nombre }}">
    <img class="visor__img" src="" alt="">
    <button type="button" class="visor__cerrar" aria-label="Cerrar">×</button>
    @if($n > 1)
    <button type="button" class="visor__ant" aria-label="Foto anterior">‹</button>
    <button type="button" class="visor__sig" aria-label="Foto siguiente">›</button>
    @endif
</dialog>
@endsection
