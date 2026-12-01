<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesionController extends Controller
{
    public function form()
    {
        return Auth::check() ? redirect()->route('panel.resumen') : view('panel.entrar');
    }

    public function entrar(Request $request)
    {
        $datos = $request->validate(['email' => ['required', 'email'], 'password' => ['required']], [
            'email.required' => 'Escribe tu correo.', 'email.email' => 'Ese correo no es válido.', 'password.required' => 'Escribe tu contraseña.',
        ]);
        if (! Auth::attempt($datos, $request->boolean('recordar'))) {
            return back()->withErrors(['email' => 'El correo o la contraseña no coinciden.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('panel.resumen'));
    }

    public function salir(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('panel.entrar');
    }
}
