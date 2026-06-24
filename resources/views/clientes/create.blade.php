@extends('layouts.app')

@section('title', 'Nuevo cliente')

@section('content')
<div class="card" style="max-width:560px;">
    <h1>Nuevo cliente</h1>
    <form method="POST" action="/clientes">
        @csrf
        <label for="nombre">Nombre completo *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>

        <label for="nit_ci">CI / NIT *</label>
        <input type="text" id="nit_ci" name="nit_ci" value="{{ old('nit_ci') }}" required>

        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}">

        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}">

        <div class="acciones">
            <button type="submit" class="btn">Guardar</button>
            <a href="/clientes" class="btn btn--ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
