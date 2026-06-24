@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
<div class="card" style="max-width:560px;">
    <h1>Editar cliente</h1>
    <form method="POST" action="/clientes/{{ $cliente->id }}">
        @csrf @method('PUT')
        <label for="nombre">Nombre completo *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" required>

        <label for="nit_ci">CI / NIT *</label>
        <input type="text" id="nit_ci" name="nit_ci" value="{{ old('nit_ci', $cliente->nit_ci) }}" required>

        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}">

        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion) }}">

        <div class="acciones">
            <button type="submit" class="btn">Actualizar</button>
            <a href="/clientes" class="btn btn--ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
