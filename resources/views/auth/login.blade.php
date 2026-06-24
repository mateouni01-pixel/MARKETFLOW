@extends('layouts.guest')

@section('title', 'Iniciar sesión')

@section('content')
<h1>Iniciar sesión</h1>
<p style="text-align:center;">Accede al sistema de facturación</p>

@if($errors->any())
    <div class="errors">{{ $errors->first() }}</div>
@endif

<form method="POST" action="/login">
    @csrf
    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required>

    <label style="display:flex;align-items:center;gap:0.5rem;font-weight:400;margin-bottom:1rem;">
        <input type="checkbox" name="remember" style="width:auto;margin:0;"> Recordarme
    </label>

    <button type="submit" class="btn" style="width:100%;">Entrar</button>
</form>

<div class="auth-links">
    <a href="/">← Volver al inicio</a><br><br>
    ¿No tienes cuenta? <a href="/register">Regístrate aquí</a>
</div>
@endsection
