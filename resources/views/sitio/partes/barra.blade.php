{{--
    Barra flotante (estilo de la barra de agenciavandu.com): cápsula con luz que se desliza, texto que se descifra,
    menú de experiencias, buscador (tecla /), hora de Mérida, botón Reservar y menú en celular.
    Datos: $barraCategorias, $barraDestacadas y $barraBuscable vienen de AppServiceProvider (View::composer).
    $espacio = false en el Inicio, donde la barra va encima de la portada.
--}}
@php
    $espacio ??= true;
    $flecha = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
    $menu = [
        ['Experiencias', route('experiencias'), 'experiencias'],
        ['Blog', route('blog'), 'blog'],
        ['Contacto', route('contacto'), 'contacto'],
    ];
@endphp
@if($espacio)<div class="gx-espacio" aria-hidden="true"></div>@endif
<header class="gx-cab" data-cab>
    <div class="gx-capsula">
        <a href="{{ route('inicio') }}" class="gx-logo" aria-label="El guía de experiencias, inicio"><img src="{{ asset('img/logo-crema.png') }}" alt="" width="40" height="40"><span>El guía de<br>experiencias</span></a>
        <nav class="gx-menu" aria-label="Principal" data-menu>
            <span class="gx-luz" aria-hidden="true"></span>
            @foreach($menu as $k => [$texto, $url, $clave])
                <a href="{{ $url }}" data-menu-item="{{ $k }}" @if(($seccion ?? '') === $clave) aria-current="page" @endif @if($k === 0) aria-haspopup="true" aria-expanded="false" aria-controls="gx-mega" @endif><small>{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</small><span data-descifra>{{ $texto }}</span></a>
            @endforeach
        </nav>
        <button type="button" class="gx-buscar" data-paleta-abrir aria-label="Buscar en el sitio (tecla /)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <span class="gx-kbd">/</span>
        </button>
        <span class="gx-reloj"><span class="gx-cuadro" aria-hidden="true"></span>Mérida <time data-reloj>--:--:--</time></span>
        <a href="{{ route('experiencias') }}" class="gx-reservar">Reservar <span class="gx-reservar-caja">{!! $flecha !!}</span></a>
        <button type="button" class="gx-hamburguesa" data-movil-abrir aria-expanded="false" aria-controls="gx-movil" aria-label="Abrir menú"><span></span><span></span></button>
        <span class="gx-avance" data-avance aria-hidden="true"></span>
    </div>

    <div class="gx-mega" id="gx-mega" data-mega>
        <div class="gx-mega-col">
            <p class="gx-mega-titulo">Por categoría</p>
            @foreach($barraCategorias as $i => $c)
                <a href="{{ route('experiencias', ['categoria' => $c->slug]) }}"><small>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</small><b>{{ $c->nombre }}</b><i aria-hidden="true">↗</i><span>{{ $c->experiencias_count }} {{ $c->experiencias_count === 1 ? 'experiencia' : 'experiencias' }}@if($c->descripcion) · {{ $c->descripcion }}@endif</span></a>
            @endforeach
            <a href="{{ route('experiencias') }}"><small>→</small><b>Todo el catálogo</b><i aria-hidden="true">↗</i></a>
        </div>
        <div class="gx-mega-col">
            <p class="gx-mega-titulo">Destacadas</p>
            @foreach($barraDestacadas as $e)
                <a href="{{ route('experiencias.ver', $e) }}" class="gx-mega-exp">
                    @if($e->foto)<img src="{{ asset($e->foto) }}" alt="" loading="lazy" width="56" height="56">@endif
                    <b>{{ $e->nombre }}</b><i aria-hidden="true">↗</i>
                    <span>@if($e->precio_texto)Desde {{ $e->precio_texto }} {{ $e->unidad_nombre }}@else Precio a consultar @endif</span>
                </a>
            @endforeach
        </div>
        <div class="gx-mega-cta">
            <p class="gx-mega-gris">¿No sabes cuál elegir?</p>
            <p class="gx-mega-frase">Cuéntanos fechas y cuántos van. Te recomendamos la experiencia ideal.</p>
            <a href="{{ \App\Support\Whatsapp::numero() ? \App\Support\Whatsapp::enlace() : route('contacto') }}" data-evento="clic_whatsapp" data-etiqueta="barra" rel="noopener">Escríbenos por WhatsApp →</a>
        </div>
    </div>

    <nav class="gx-movil" id="gx-movil" data-movil aria-label="Menú">
        <a href="{{ route('inicio') }}"><small>00</small>Inicio</a>
        @foreach($menu as $k => [$texto, $url])
            <a href="{{ $url }}"><small>{{ str_pad($k + 1, 2, '0', STR_PAD_LEFT) }}</small>{{ $texto }}</a>
        @endforeach
        <a href="{{ route('experiencias') }}" class="gx-movil-cta">Reservar experiencia →</a>
    </nav>
</header>

<div class="gx-paleta" data-paleta hidden>
    <div class="gx-paleta-caja" role="dialog" aria-modal="true" aria-label="Buscar en el sitio">
        <input type="text" placeholder="Busca: cenotes, Izamal, kayak, contacto…" data-paleta-q aria-label="Buscar" autocomplete="off">
        <div class="gx-paleta-res" role="listbox">
            @foreach($barraBuscable as $b)
                <a href="{{ $b['href'] }}" role="option" data-paleta-op data-texto="{{ $b['buscar'] }}"><span>{{ $b['texto'] }}</span><small>{{ $b['tipo'] }}</small></a>
            @endforeach
            <p class="gx-paleta-nada" data-paleta-nada hidden>No encontramos eso. ¿Nos escribes por WhatsApp?</p>
        </div>
        <p class="gx-paleta-pie"><span><span class="gx-kbd">↑</span> <span class="gx-kbd">↓</span> moverte</span><span><span class="gx-kbd">Enter</span> abrir</span><span><span class="gx-kbd">Esc</span> cerrar</span></p>
    </div>
</div>
