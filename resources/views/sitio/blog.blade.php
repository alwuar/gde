@extends('sitio.layout')
@php $nombreCat = $categoria ? config('gde.categorias_blog.' . $categoria) : null; @endphp
@section('titulo', $nombreCat ? $nombreCat . ' · Blog Descubriendo Yucatán' : 'Blog Descubriendo Yucatán')
@section('descripcion', 'Historias, guías y consejos para conocer Yucatán: cenotes, haciendas, pueblos mágicos, gastronomía y naturaleza.')
@section('seccion', 'blog')

@section('contenido')
<div class="contenedor">
    <header class="blog-cabecera">
        <p class="etiqueta etiqueta--oscura">El blog de El guía de experiencias</p>
        <h1 class="t-1" style="color: var(--selva); font-size: clamp(48px, 7vw, 88px)">{{ $nombreCat ?? 'Descubriendo Yucatán' }}</h1>
        <p class="entradilla" style="max-width: 620px">Historias, guías y consejos para conocer el estado como lo conocen quienes lo caminan.</p>
        <nav class="pastillas" style="justify-content: center; margin-top: 8px" aria-label="Categorías del blog">
            <a class="pastilla" href="{{ route('blog') }}" @if(!$categoria) aria-current="true" @endif>Todo</a>
            @foreach(config('gde.categorias_blog') as $clave => $nombre)
                @if(in_array($clave, $categoriasConArticulos))
                    <a class="pastilla" href="{{ route('blog.categoria', $clave) }}" @if($categoria === $clave) aria-current="true" @endif>{{ $nombre }}</a>
                @endif
            @endforeach
        </nav>
    </header>

    @if($destacado)
        <a class="portada-blog" href="{{ route('blog.ver', $destacado) }}">
            <div class="portada-blog__foto">@if($destacado->portada)<img src="{{ asset($destacado->portada) }}" alt="{{ $destacado->portada_alt }}">@endif<span class="insignia" style="top: 18px; left: 18px">Destacado</span></div>
            <div class="portada-blog__texto">
                <span class="meta">{{ $destacado->categoria_nombre }} · {{ $destacado->minutos_lectura }} min de lectura</span>
                <h2 class="t-2" style="color: var(--selva)">{{ $destacado->titulo }}</h2>
                <p class="entradilla">{{ $destacado->resumen }}</p>
                <span class="enlace">Leer artículo →</span>
            </div>
        </a>
    @endif

    @php $resto = $articulos->getCollection()->reject(fn ($a) => $destacado && $a->is($destacado)); @endphp
    <section style="border-top: 1px solid var(--beige); padding: 40px 0 96px; display: flex; flex-direction: column; gap: 28px">
        @if($resto->isNotEmpty())
            <h2 class="t-3" style="color: var(--selva)">{{ $categoria ? 'Artículos' : 'Lo más reciente' }}</h2>
            <div class="articulos">
                @foreach($resto as $a)
                    @include('sitio.partes.articulo', ['a' => $a, 'resumen' => true])
                @endforeach
            </div>
            @if($articulos->hasPages())
                <nav class="paginacion" aria-label="Páginas">
                    @foreach($articulos->getUrlRange(1, $articulos->lastPage()) as $pagina => $url)
                        <a href="{{ $url }}" @if($pagina === $articulos->currentPage()) aria-current="page" @endif>{{ $pagina }}</a>
                    @endforeach
                </nav>
            @endif
        @elseif(!$destacado)
            <div class="vacio"><p class="t-3" style="color: var(--selva)">Pronto habrá artículos aquí</p></div>
        @else
            <p class="nota" style="text-align: center">Muy pronto, más historias de Yucatán.</p>
        @endif
    </section>
</div>

<section class="oscuro">
    <div class="contenedor" style="padding: 72px var(--margen); display: flex; flex-wrap: wrap; gap: 32px; align-items: center; justify-content: space-between">
        <div style="max-width: 640px; display: flex; flex-direction: column; gap: 12px">
            <h2 class="t-2">De la lectura a la experiencia</h2>
            <p class="entradilla" style="color: var(--arena)">Todo lo que lees aquí se puede vivir. Explora el catálogo y reserva por WhatsApp.</p>
        </div>
        <a class="boton boton--claro boton--grande" href="{{ route('experiencias') }}">Ver experiencias</a>
    </div>
</section>
@endsection
