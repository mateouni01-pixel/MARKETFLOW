@extends('layouts.app')

@section('title', 'Editar proveedor')

@section('content')
<div class="card" style="max-width:560px;">
    <h1>Editar proveedor</h1>
    <form method="POST" action="/proveedores/{{ $proveedor->id }}">
        @csrf
        @method('PUT')
        
        <label for="nombre">Nombre / Razón Social *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" required>

        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}">

        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $proveedor->direccion) }}">

        <label for="email">Correo Electrónico</label>
        <input type="email" id="email" name="email" value="{{ old('email', $proveedor->email) }}">

        <div class="acciones">
            <button type="submit" class="btn">Actualizar</button>
            <a href="/proveedores" class="btn btn--ghost">Cancelar</a>
        </div>
    </form>
</div>
@endsection
