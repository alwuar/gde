<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CuentaController extends Controller
{
    public function edit()
    {
        return view('panel.cuenta', ['u' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $u = $request->user();
        $d = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($u->id)],
            'password_actual' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(10)],
        ], [], ['name' => 'nombre', 'password_actual' => 'contraseña actual', 'password' => 'contraseña nueva']);
        $u->name = $d['name'];
        $u->email = $d['email'];
        if (! empty($d['password'])) {
            $u->password = Hash::make($d['password']);
        }
        $u->save();

        return back()->with('ok', 'Cuenta actualizada.');
    }
}
