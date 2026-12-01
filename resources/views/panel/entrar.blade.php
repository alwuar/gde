<!doctype html>
<html lang="es-MX">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Entrar · Panel · El guía de experiencias</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite('resources/js/panel.js')
</head>
<body>
<div class="entrar">
    <form method="post" action="{{ route('panel.entrar') }}">
        @csrf
        <img src="{{ asset('img/logo.png') }}" alt="El guía de experiencias">
        <h1>Panel del sitio</h1>
        @if($errors->any())<div class="aviso aviso--error" role="alert" style="margin: 0">{{ $errors->first() }}</div>@endif
        <label class="campo"><span>Correo</span><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
        <label class="campo"><span>Contraseña</span><input type="password" name="password" required autocomplete="current-password"></label>
        <label class="casilla"><input type="checkbox" name="recordar" value="1"> Mantener la sesión abierta</label>
        <button class="boton boton--primario" type="submit">Entrar</button>
    </form>
</div>
</body>
</html>
