<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Empresa; // <-- Importante: Asegúrate de tener este modelo creado
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/panel');
        }

        return back()->withErrors([
            'email' => 'Credenciales incorrectas.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 1. Validamos todos los campos, incluyendo el de la empresa
        $data = $request->validate([
            'nombre_empresa' => ['required', 'string', 'min:2', 'max:150'],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // 2. Creamos la empresa primero para obtener su ID
        $empresa = Empresa::create([
            'nombre' => $data['nombre_empresa'],
        ]);

        // 3. Creamos el usuario vinculándolo a la empresa creada
        $user = User::create([
            'empresa_id' => $empresa->id, // <-- Aquí solucionamos el error de tu captura
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/panel')->with('success', '¡Cuenta creada! Ya puedes usar el sistema.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}