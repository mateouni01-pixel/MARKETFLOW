@extends('layouts.guest')

@section('title', 'Registro')

@section('content')
<h1>Crear cuenta</h1>
<p style="text-align:center;">Regístrate para usar ventas, compras y facturación</p>

@if($errors->any())
    <div class="errors">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="POST" action="/register">
    @csrf
    
    <label for="nombre_empresa">Nombre de la Empresa / Negocio</label>
    <input type="text" id="nombre_empresa" name="nombre_empresa" value="{{ old('nombre_empresa') }}" required placeholder="Ej. Distribuidora Alfa">

    <label for="name">Nombre completo</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Ej. Juan Pérez">

    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="correo@ejemplo.com">

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required minlength="6">

    <label for="password_confirmation">Confirmar contraseña</label>
    <input type="password" id="password_confirmation" name="password_confirmation" required>

    <button type="submit" class="btn" style="width:100%;">Registrarme</button>
</form>

<div class="auth-links">
    <a href="/">← Volver al inicio</a><br><br>
    ¿Ya tienes cuenta? <a href="/login">Inicia sesión</a>
</div>
@endsection