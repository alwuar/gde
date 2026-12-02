@extends('sitio.layout')
@php use App\Support\Ajustes; use App\Support\Whatsapp;
    // Todo texto del Inicio se edita en Panel › Ajustes › Textos del Inicio; vacío = texto de ejemplo
    $t = fn (string $k) => Ajustes::get($k) ?: (Ajustes::DEFAULTS[$k] ?? '');
@endphp
@section('clase_body', 'oscuro')

@section('contenido')
<section class="hero">
    <img class="hero__foto" src="{{ asset($t('inicio_foto')) }}" alt="" fetchpriority="high">
    <div class="hero__contenido">
        <p class="t-gigante" aria-hidden="true">{{ $t('inicio_palabra') }}</p>
        <h1>{{ rtrim($t('inicio_titulo'), '.') }}. {{ $t('inicio_subtitulo') }}</h1>
        <a class="boton boton--claro boton--grande" href="{{ route('experiencias') }}">{{ $t('inicio_boton') }} <span class="flecha" aria-hidden="true">→</span></a>
    </div>
</section>

@if($categorias->isNotEmpty())
<section class="seccion" aria-labelledby="t-cat">
    <div class="encabezado">
        <p class="etiqueta">{{ $t('experiencias_etiqueta') }}</p>
        <h2 id="t-cat" class="t-1 aparece">{{ $t('experiencias_titulo') }}</h2>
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
        <p class="etiqueta">{{ $t('nosotros_etiqueta') }}</p>
        <div>
            <h2 class="t-2 aparece">{{ $t('nosotros_titulo') }}</h2>
            <div class="nosotros__datos">
                <p class="entradilla" style="font-size: 17px; color: var(--arena)">{{ $t('nosotros_texto') }}</p>
                <div><p class="dato__numero">{{ $total }}</p><p class="dato__texto">{{ $t('total_texto') }}</p></div>
                @foreach([1, 2] as $n)
                    @if(Ajustes::get('dato_' . $n . '_numero'))
                        <div><p class="dato__numero">{{ Ajustes::get('dato_' . $n . '_numero') }}</p><p class="dato__texto">{{ Ajustes::get('dato_' . $n . '_texto') }}</p></div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>

@if($destacadas->isNotEmpty())
<section class="seccion" aria-labelledby="t-dest">
    <div class="contenedor" style="padding-top: 120px; padding-bottom: 56px">
        <div class="fila-titulo">
            <h2 id="t-dest" class="t-1" style="color: var(--gris-claro)">{{ $t('destacadas_titulo') }}</h2>
            <p style="margin: 0; max-width: 380px; color: var(--beige)">{{ $t('destacadas_texto') }}</p>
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
                    <span class="chip">{{ $t('destacadas_boton') }} →</span>
                </div>
                <div class="destacada__foto">@if($e->foto)<img src="{{ asset($e->foto) }}" alt="{{ $e->nombre }}" loading="lazy" width="400" height="500">@endif</div>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="seccion">
    <div class="encabezado">
        <p class="etiqueta">{{ $t('pasos_etiqueta') }}</p>
        <div>
            <h2 class="t-2 aparece">{{ $t('pasos_titulo') }}</h2>
            <ol class="pasos" style="list-style: none; padding: 0">
                @foreach([1, 2, 3, 4] as $n)
                    <li class="paso"><p class="paso__num">0{{ $n }} · Paso</p><p class="paso__titulo">{{ $t('paso_' . $n . '_titulo') }}</p><p>{{ $t('paso_' . $n . '_texto') }}</p></li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

@if($articulos->isNotEmpty())
<section class="claro" style="background: var(--crema); color: var(--tinta)" aria-labelledby="t-blog">
    <div class="encabezado" style="padding-bottom: 56px">
        <p class="etiqueta">{{ $t('blog_etiqueta') }}</p>
        <div class="fila-titulo">
            <h2 id="t-blog" class="t-2" style="color: var(--selva); max-width: 720px">{{ $t('blog_titulo') }}</h2>
            <a class="enlace" href="{{ route('blog') }}">{{ $t('blog_enlace') }} →</a>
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
    <img class="llamado__foto" src="{{ asset($t('cta_foto')) }}" alt="" loading="lazy">
    <div class="llamado__contenido">
        <img src="{{ asset('img/logo-crema.png') }}" alt="" width="120" height="120">
        <h2 class="t-1" style="max-width: 820px">{{ $t('cta_titulo') }}</h2>
        <p class="entradilla" style="max-width: 520px; color: var(--arena)">{{ $t('cta_texto') }}</p>
        <a class="boton boton--claro boton--grande" href="{{ Whatsapp::numero() ? Whatsapp::enlace() : route('contacto') }}" data-evento="clic_whatsapp" data-etiqueta="inicio" rel="noopener">@include('sitio.partes.icono-wa') {{ $t('cta_boton') }}</a>
    </div>
</section>
@endsection
