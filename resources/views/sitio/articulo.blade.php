@extends('sitio.layout')
@section('titulo', $a->seo_titulo ?: $a->titulo)
@section('descripcion', (string) ($a->seo_descripcion ?: $a->resumen))
@section('imagen', $a->portada ? asset($a->portada) : '')
@section('og_tipo', 'article')
@section('seccion', 'blog')
@if($a->estado !== 'publicado' || $a->programado) @section('noindex', '1') @endif

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'BlogPosting',
            'headline' => $a->titulo,
            'description' => $a->resumen,
            'image' => $a->portada ? [asset($a->portada)] : [],
            'datePublished' => $a->publicado_en?->toAtomString(),
            'dateModified' => $a->updated_at?->toAtomString(),
            'author' => ['@type' => 'Organization', 'name' => 'El guía de experiencias', 'url' => url('/')],
            'publisher' => ['@type' => 'Organization', 'name' => 'El guía de experiencias', 'logo' => ['@type' => 'ImageObject', 'url' => asset('img/logo.png')]],
            'mainEntityOfPage' => route('blog.ver', $a),
            'articleSection' => $a->categoria_nombre,
            'inLanguage' => 'es-MX',
        ],
        ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Blog', 'item' => route('blog')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $a->categoria_nombre, 'item' => route('blog.categoria', $a->categoria)],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $a->titulo, 'item' => route('blog.ver', $a)],
        ]],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script>window.gdeEventos = [['leer_articulo', { articulo: @json($a->titulo) }]];</script>
@endpush

@section('contenido')
@php
    $compartirTexto = rawurlencode($a->titulo . ' ' . route('blog.ver', $a));
    $primera = $experiencias->first();
@endphp
<header class="articulo-cabeza">
    <p class="miga"><a href="{{ route('blog') }}">Blog</a> / <a href="{{ route('blog.categoria', $a->categoria) }}">{{ $a->categoria_nombre }}</a></p>
    @if($a->estado !== 'publicado' || $a->programado)<p class="alerta" style="margin: 0">Vista previa: este artículo aún no está publicado.</p>@endif
    <h1 class="t-1" style="color: var(--selva)">{{ $a->titulo }}</h1>
    @if($a->resumen)<p class="entradilla" style="max-width: 680px; color: #3A4535">{{ $a->resumen }}</p>@endif
    <div class="autor">
        <span style="display: flex; gap: 10px; align-items: center"><img src="{{ asset('img/logo.png') }}" alt=""><strong style="color: var(--tinta)">{{ $a->autor }}</strong></span>
        @if($a->publicado_en)<time datetime="{{ $a->publicado_en->toDateString() }}">{{ $a->publicado_en->locale('es')->translatedFormat('j \d\e F \d\e Y') }}</time>@endif
        <span>{{ $a->minutos_lectura }} min de lectura</span>
    </div>
</header>

@if($a->portada)
<div class="contenedor"><figure class="articulo-portada" style="margin: 0"><img src="{{ asset($a->portada) }}" alt="{{ $a->portada_alt }}" fetchpriority="high"></figure></div>
@endif

<div class="contenedor">
    <div class="articulo-cuerpo">
        <aside class="indice" aria-label="En este artículo">
            @if($indice)
                <p class="meta" style="margin: 0">En este artículo</p>
                @foreach($indice as [$id, $texto])<a href="#{{ $id }}">{{ $texto }}</a>@endforeach
            @endif
            <div class="compartir">
                <a href="https://wa.me/?text={{ $compartirTexto }}" aria-label="Compartir por WhatsApp" rel="noopener" target="_blank" data-evento="compartir" data-etiqueta="whatsapp">@include('sitio.partes.icono-wa', ['tam' => 18])</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(route('blog.ver', $a)) }}" aria-label="Compartir en Facebook" rel="noopener" target="_blank" data-evento="compartir" data-etiqueta="facebook">f</a>
                <button type="button" data-compartir aria-label="Copiar enlace"><svg class="icono" style="width: 18px; height: 18px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/></svg></button>
            </div>
        </aside>

        <article class="prosa">
            {!! $contenido !!}
            <div class="etiquetas"><a href="{{ route('blog.categoria', $a->categoria) }}">{{ $a->categoria_nombre }}</a></div>
        </article>

        @if($primera)
        <aside class="lateral">
            @if($primera->foto)<img src="{{ asset($primera->foto) }}" alt="" loading="lazy">@endif
            <div class="lateral__texto">
                <p class="meta" style="margin: 0">Vívelo con nosotros</p>
                <p class="serif" style="margin: 0; font-size: 24px; line-height: 1.2">{{ $primera->nombre }}</p>
                @if($primera->precio_texto)<p style="margin: 0; font-size: 15px">Desde <strong>{{ $primera->precio_texto }}</strong> {{ $primera->unidad_nombre }}@if($primera->duracion_texto) · {{ $primera->duracion_texto }}@endif</p>@endif
                <a class="boton boton--selva" href="{{ route('experiencias.ver', $primera) }}" data-evento="articulo_a_experiencia" data-etiqueta="{{ $primera->nombre }}">Ver experiencia</a>
            </div>
        </aside>
        @endif
    </div>
</div>

@if($experiencias->isNotEmpty())
<section class="franja">
    <div class="contenedor franja__interior">
        <h2 class="t-3" style="color: var(--selva)">Experiencias para completar tu viaje</h2>
        <div class="articulos">
            @foreach($experiencias as $e)
                <a class="tarjeta-blanca" href="{{ route('experiencias.ver', $e) }}" data-evento="articulo_a_experiencia" data-etiqueta="{{ $e->nombre }}">
                    @if($e->foto)<img src="{{ asset($e->foto) }}" alt="" loading="lazy">@endif
                    <div>
                        <span style="font-size: 13px; font-weight: 600; color: var(--olivo-texto)">{{ $e->categoria?->nombre }}@if($e->duracion_texto) · {{ $e->duracion_texto }}@endif</span>
                        <span class="serif" style="font-size: 22px">{{ $e->nombre }}</span>
                        @if($e->precio_texto)<span style="font-size: 15px">Desde <strong>{{ $e->precio_texto }}</strong> {{ $e->unidad_nombre }}</span>@endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($mas->isNotEmpty())
<section class="contenedor" style="padding: 72px var(--margen) 96px; display: flex; flex-direction: column; gap: 28px">
    <h2 class="t-3" style="color: var(--selva)">Sigue leyendo</h2>
    <div class="articulos">
        @foreach($mas as $m)
            @include('sitio.partes.articulo', ['a' => $m])
        @endforeach
    </div>
</section>
@endif
@endsection
