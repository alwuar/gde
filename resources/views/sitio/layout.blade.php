@php
    use App\Support\Ajustes;
    use App\Support\Whatsapp;
    $nombreSitio = 'El guía de experiencias';
    $tituloPagina = trim($__env->yieldContent('titulo'));
    $tituloCompleto = $tituloPagina ? $tituloPagina . ' · ' . $nombreSitio : $nombreSitio . ' · Experiencias en Yucatán';
    $descripcion = trim($__env->yieldContent('descripcion')) ?: Ajustes::get('seo_descripcion');
    $imagenOg = trim($__env->yieldContent('imagen')) ?: asset(Ajustes::get('inicio_foto'));
    $canonica = trim($__env->yieldContent('canonica')) ?: url()->current();
    $ga = Ajustes::get('ga4_id');
    $seccion = trim($__env->yieldContent('seccion'));
@endphp
<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tituloCompleto }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($descripcion), 160) }}">
    <link rel="canonical" href="{{ $canonica }}">
    @hasSection('noindex')<meta name="robots" content="noindex">@endif
    <meta property="og:type" content="@yield('og_tipo', 'website')">
    <meta property="og:site_name" content="{{ $nombreSitio }}">
    <meta property="og:locale" content="es_MX">
    <meta property="og:title" content="{{ $tituloPagina ?: $nombreSitio }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($descripcion), 200) }}">
    <meta property="og:url" content="{{ $canonica }}">
    <meta property="og:image" content="{{ $imagenOg }}">
    <meta name="twitter:card" content="summary_large_image">
    @if(Ajustes::get('search_console'))<meta name="google-site-verification" content="{{ Ajustes::get('search_console') }}">@endif
    <meta name="theme-color" content="#16241B">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @if($ga)
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('consent', 'default', { analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
            gtag('js', new Date());
            gtag('config', @json($ga));
        </script>
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga }}"></script>
    @endif
    @vite('resources/js/sitio.js')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $nombreSitio,
        'url' => url('/'),
        'logo' => asset('img/logo.png'),
        'image' => asset(Ajustes::get('inicio_foto')),
        'telephone' => Whatsapp::numero() ? '+' . Whatsapp::numero() : null,
        'email' => Ajustes::get('correo') ?: null,
        'areaServed' => 'Yucatán, México',
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Mérida', 'addressRegion' => 'Yucatán', 'addressCountry' => 'MX'],
        'sameAs' => array_values(array_filter([Ajustes::get('instagram'), Ajustes::get('facebook'), Ajustes::get('tiktok')])),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
</head>
<body class="@yield('clase_body')">
<a class="saltar" href="#contenido">Saltar al contenido</a>

<header class="barra">
    <div class="barra__fila">
        <a class="barra__marca" href="{{ route('inicio') }}"><img src="{{ asset('img/logo-crema.png') }}" alt="" width="46" height="46"><span>El guía de experiencias</span></a>
        <nav class="barra__nav" aria-label="Principal">
            <a href="{{ route('experiencias') }}" @if($seccion === 'experiencias') aria-current="page" @endif>Experiencias</a>
            <a href="{{ route('blog') }}" @if($seccion === 'blog') aria-current="page" @endif>Blog</a>
            <a href="{{ route('contacto') }}" @if($seccion === 'contacto') aria-current="page" @endif>Contacto</a>
        </nav>
        <a class="barra__reservar" href="{{ route('experiencias') }}">Reservar experiencia</a>
        <button class="barra__menu" type="button" data-menu aria-expanded="false" aria-controls="menu-movil" aria-label="Abrir menú">
            <svg class="icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 8h16M4 16h16"/></svg>
        </button>
    </div>
</header>
<nav id="menu-movil" class="menu-movil" aria-label="Menú">
    <a href="{{ route('inicio') }}">Inicio</a>
    <a href="{{ route('experiencias') }}">Experiencias</a>
    <a href="{{ route('blog') }}">Blog</a>
    <a href="{{ route('contacto') }}">Contacto</a>
    <a class="boton boton--claro boton--grande" href="{{ route('experiencias') }}">Reservar experiencia</a>
</nav>

<main id="contenido">
    @yield('contenido')
</main>

<footer class="pie">
    <div class="pie__rejilla">
        <div><p class="pie__lema">Descubre Yucatán.<br>Explora sin límites.</p></div>
        <div>
            <p class="pie__titulo">Explora</p>
            <a href="{{ route('experiencias') }}">Experiencias</a>
            <a href="{{ route('blog') }}">Blog</a>
            <a href="{{ route('contacto') }}">Contacto</a>
        </div>
        <div>
            <p class="pie__titulo">Contacto</p>
            @if(Whatsapp::numero())<a href="{{ Whatsapp::enlace() }}" data-evento="clic_whatsapp" data-etiqueta="pie" rel="noopener">WhatsApp</a>@endif
            @if(Ajustes::get('correo'))<a href="mailto:{{ Ajustes::get('correo') }}">{{ Ajustes::get('correo') }}</a>@endif
            <span>Mérida, Yucatán</span>
        </div>
        <div>
            <p class="pie__titulo">Síguenos</p>
            @foreach(['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok'] as $red => $nombre)
                @if(Ajustes::get($red))<a href="{{ Ajustes::get($red) }}" rel="noopener" target="_blank">{{ $nombre }}</a>@endif
            @endforeach
        </div>
    </div>
    <p class="pie__marca" aria-hidden="true">El guía de experiencias</p>
    <div class="pie__legal">
        <span>© {{ date('Y') }} El guía de experiencias</span>
        @foreach(config('gde.paginas_legales') as $slug => $nombre)
            <a href="{{ route('legal.' . $slug) }}">{{ $nombre }}</a>
        @endforeach
    </div>
</footer>

@if(Whatsapp::numero())
<a class="wa-flotante" href="{{ Whatsapp::enlace() }}" data-evento="clic_whatsapp" data-etiqueta="flotante" aria-label="Escríbenos por WhatsApp" rel="noopener">
    @include('sitio.partes.icono-wa', ['tam' => 28])
</a>
@endif

@if($ga)
<div id="cookies" class="cookies" role="region" aria-label="Aviso de cookies" hidden>
    <p>Usamos cookies de analítica para saber qué experiencias interesan más. <a href="{{ route('legal.aviso-de-privacidad') }}">Aviso de privacidad</a>.</p>
    <button type="button" class="boton boton--borde" data-cookies="no">Rechazar</button>
    <button type="button" class="boton boton--claro" data-cookies="si">Aceptar</button>
</div>
@endif
@stack('final')
</body>
</html>
