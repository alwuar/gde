@extends('panel.layout')
@section('titulo', 'Mi cuenta')
@section('contenido')
<div class="cabeza"><div><h1>Mi cuenta</h1><p>Tus datos para entrar al panel.</p></div></div>
<form class="tarjeta" method="post" action="{{ route('panel.cuenta.update') }}" style="max-width: 560px; display: flex; flex-direction: column; gap: 16px">
    @csrf @method('put')
    <label class="campo"><span>Nombre</span><input name="name" value="{{ old('name', $u->name) }}" required></label>
    <label class="campo"><span>Correo</span><input type="email" name="email" value="{{ old('email', $u->email) }}" required autocomplete="username"></label>
    <h2 style="margin: 8px 0 0">Cambiar contraseña</h2>
    <label class="campo"><span>Contraseña actual</span><input type="password" name="password_actual" autocomplete="current-password">@error('password_actual')<span class="error">{{ $message }}</span>@enderror</label>
    <label class="campo"><span>Contraseña nueva</span><input type="password" name="password" autocomplete="new-password"><span class="ayuda">Mínimo 10 caracteres.</span>@error('password')<span class="error">{{ $message }}</span>@enderror</label>
    <label class="campo"><span>Repite la contraseña nueva</span><input type="password" name="password_confirmation" autocomplete="new-password"></label>
    <div><button class="boton boton--primario" type="submit">Guardar</button></div>
</form>
@endsection
