@extends('sitio.layout')
@php use App\Support\Ajustes; use App\Support\Whatsapp; @endphp
@section('clase_body', 'oscuro')

@section('contenido')
<section class="hero">
    <img class="hero__foto" src="{{ asset(Ajustes::get('inicio_foto')) }}" alt="" fetchpriority="high">
    <div class="hero__contenido">
        <p class="t-gigante" aria-hidden="true">{{ Ajustes::get('inicio_palabra') }}</p>
        <h1>{{ Ajustes::get('inicio_titulo') }}. {{ Ajustes::get('inicio_subtitulo') }}</h1>
        <a class="boton boton--claro boton--grande" href="{{ route('experiencias') }}">{{ Ajustes::get('inicio_boton') }} <span class="flecha" aria-hidden="true">→</span></a>
    </div>
</section>

@if($categorias->isNotEmpty())
<section class="seccion" aria-labelledby="t-cat">
    <div class="encabezado">
        <p class="etiqueta">Experiencias</p>
        <h2 id="t-cat" class="t-1 aparece">{{ Ajustes::get('experiencias_titulo') }}</h2>
    </div>
    <div class="categorias">
        @foreach($categorias as $c)
            <a class="categoria" href="{{ route('experiencias', ['categoria' => $c->slug]) }}">
                <div class="categoria__cabeza"><strong>{{ $c->nombre }}</strong><span>/ {{ $c->experiencias_count }} {{ $c->experiencias_count === 1 ? 'experiencia' : 'experiencias' }}</span></div>
                <div class="categoria__foto">@if($c->foto)<img src="{{ asset($c->foto) }}" alt="" loading="lazy" width="450" height="600">@endif</div>
                <span class="categoria__texto">{{ $c->descripcion }}</span>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="seccion">
    <div class="encabezado">
        <p class="etiqueta">Quiénes somos</p>
        <div>
            <h2 class="t-2 aparece">{{ Ajustes::get('nosotros_titulo') }}</h2>
            <div class="nosotros__datos">
                <p class="entradilla" style="font-size: 17px; color: var(--arena)">{{ Ajustes::get('nosotros_texto') }}</p>
                <div><p class="dato__numero">{{ $total }}</p><p class="dato__texto">experiencias para elegir</p></div>
                @if(Ajustes::get('dato_1_numero'))
                    <div><p class="dato__numero">{{ Ajustes::get('dato_1_numero') }}</p><p class="dato__texto">{{ Ajustes::get('dato_1_texto') }}</p></div>
                @endif
            </div>
        </div>
    </div>
</section>

@if($destacadas->isNotEmpty())
<section class="seccion" aria-labelledby="t-dest">
    <div class="contenedor" style="padding-top: 120px; padding-bottom: 56px">
        <div class="fila-titulo">
            <h2 id="t-dest" class="t-1" style="color: var(--gris-claro)">Experiencias destacadas</h2>
            <p style="margin: 0; max-width: 380px; color: var(--beige)">Las favoritas de la temporada. Precio desde, sin sorpresas: el final se confirma por WhatsApp.</p>
        </div>
    </div>
    <div class="destacadas">
        @foreach($destacadas as $e)
            <a class="destacada" href="{{ route('experiencias.ver', $e) }}">
                <div class="destacada__texto">
                    <span class="meta" style="text-transform: none; letter-spacing: 0">{{ $e->categoria?->nombre }}</span>
                    <span class="destacada__nombre">{{ $e->nombre }}</span>
                    @if($e->precio_texto)<span class="precio" style="color: var(--beige)">desde <strong style="color: var(--crema)">{{ $e->precio_texto }}</strong> {{ $e->unidad_nombre }}</span>@endif
                    <span style="margin-top: auto; font-size: 13px; color: var(--gris-claro)">{{ $e->ubicacion ?: $e->zona_nombre }}@if($e->duracion_texto) · {{ $e->duracion_texto }}@endif</span>
                    <span class="chip">Ver experiencia →</span>
                </div>
                <div class="destacada__foto">@if($e->foto)<img src="{{ asset($e->foto) }}" alt="{{ $e->nombre }}" loading="lazy" width="400" height="500">@endif</div>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="seccion">
    <div class="encabezado">
        <p class="etiqueta">Cómo reservar</p>
        <div>
            <h2 class="t-2 aparece">De la idea a la experiencia en cuatro pasos, sin pagos en línea.</h2>
            <ol class="pasos" style="list-style: none; padding: 0">
                <li class="paso"><p class="paso__num">01 · Paso</p><p class="paso__titulo">Elige</p><p>Explora el catálogo y abre la ficha que te guste.</p></li>
                <li class="paso"><p class="paso__num">02 · Paso</p><p class="paso__titulo">Revisa</p><p>Precio desde, qué incluye y condiciones.</p></li>
                <li class="paso"><p class="paso__num">03 · Paso</p><p class="paso__titulo">Solicita</p><p>WhatsApp abre con la experiencia ya escrita.</p></li>
                <li class="paso"><p class="paso__num">04 · Paso</p><p class="paso__titulo">Confirma</p><p>Te damos fecha, cupo y precio final.</p></li>
            </ol>
        </div>
    </div>
</section>

@if($articulos->isNotEmpty())
<section class="claro" style="background: var(--crema); color: var(--tinta)" aria-labelledby="t-blog">
    <div class="encabezado" style="padding-bottom: 56px">
        <p class="etiqueta">Descubriendo Yucatán</p>
        <div class="fila-titulo">
            <h2 id="t-blog" class="t-2" style="color: var(--selva); max-width: 720px">{{ Ajustes::get('blog_titulo') }}</h2>
            <a class="enlace" href="{{ route('blog') }}">Leer el blog →</a>
        </div>
    </div>
    <div class="articulos contenedor" style="max-width: none; padding-bottom: 120px">
        @foreach($articulos as $a)
            @include('sitio.partes.articulo', ['a' => $a])
        @endforeach
    </div>
</section>
@endif

<section class="llamado">
    <img class="llamado__foto" src="{{ asset(Ajustes::get('cta_foto')) }}" alt="" loading="lazy">
    <div class="llamado__contenido">
        <img src="{{ asset('img/logo-crema.png') }}" alt="" width="120" height="120">
        <h2 class="t-1" style="max-width: 820px">{{ Ajustes::get('cta_titulo') }}</h2>
        <p class="entradilla" style="max-width: 520px; color: var(--arena)">{{ Ajustes::get('cta_texto') }}</p>
        <a class="boton boton--claro boton--grande" href="{{ Whatsapp::numero() ? Whatsapp::enlace() : route('contacto') }}" data-evento="clic_whatsapp" data-etiqueta="inicio" rel="noopener">@include('sitio.partes.icono-wa') Escríbenos por WhatsApp</a>
    </div>
</section>
@endsection
