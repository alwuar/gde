@php $sinLeer = \App\Models\Mensaje::whereNull('leido_en')->count(); $r = request()->route()?->getName() ?? ''; @endphp
<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo') · Panel · El guía de experiencias</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite('resources/js/panel.js')
</head>
<body data-subir-imagen="{{ route('panel.imagenes.subir') }}">
<div class="app">
    <aside class="lateral">
        <a class="lateral__marca" href="{{ route('panel.resumen') }}"><img src="{{ asset('img/logo-crema.png') }}" alt="">Panel</a>
        <button class="boton boton--chico menu-panel" type="button" data-menu-panel aria-expanded="false">Menú</button>
        <nav aria-label="Panel">
            <a href="{{ route('panel.resumen') }}" @if($r === 'panel.resumen') aria-current="page" @endif>Resumen</a>
            <a href="{{ route('panel.experiencias.index') }}" @if(str_starts_with($r, 'panel.experiencias')) aria-current="page" @endif>Experiencias</a>
            <a href="{{ route('panel.categorias.index') }}" @if(str_starts_with($r, 'panel.categorias')) aria-current="page" @endif>Categorías</a>
            <a href="{{ route('panel.articulos.index') }}" @if(str_starts_with($r, 'panel.articulos')) aria-current="page" @endif>Blog</a>
            <a href="{{ route('panel.mensajes.index') }}" @if(str_starts_with($r, 'panel.mensajes')) aria-current="page" @endif>Mensajes @if($sinLeer)<span class="contador">{{ $sinLeer }}</span>@endif</a>
            <span class="separador"></span>
            <a href="{{ route('panel.ajustes') }}" @if(str_starts_with($r, 'panel.ajustes')) aria-current="page" @endif>Ajustes</a>
            <a href="{{ route('panel.paginas.index') }}" @if(str_starts_with($r, 'panel.paginas')) aria-current="page" @endif>Páginas legales</a>
            <a href="{{ route('inicio') }}" target="_blank" rel="noopener">Ver sitio ↗</a>
        </nav>
        <div class="lateral__pie">
            <a href="{{ route('panel.cuenta') }}">{{ auth()->user()->name }} · Mi cuenta</a>
            <form method="post" action="{{ route('panel.salir') }}">@csrf<button type="submit">Salir</button></form>
        </div>
    </aside>
    <main class="principal">
        @if(session('ok'))<div class="aviso aviso--ok" role="status">{{ session('ok') }}</div>@endif
        @if(session('aviso'))<div class="aviso aviso--error" role="status">{{ session('aviso') }}</div>@endif
        @if(session('error'))<div class="aviso aviso--error" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())<div class="aviso aviso--error" role="alert">Revisa los campos marcados: {{ $errors->first() }}</div>@endif
        @yield('contenido')
    </main>
</div>
</body>
</html>
