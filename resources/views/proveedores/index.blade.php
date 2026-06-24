@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
<div class="card">
    <div class="topbar" style="margin-bottom:1rem;">
        <h1 style="margin:0;">📦 Proveedores</h1>
        <a href="/proveedores/create" class="btn">+ Nuevo proveedor</a>
    </div>

    <input type="text" class="buscar" id="buscar" placeholder="Buscar por nombre...">

    <table id="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proveedores as $p)
            <tr>
                <td>{{ $p->nombre }}</td>
                <td>{{ $p->telefono ?? '—' }}</td>
                <td>{{ $p->direccion ?? '—' }}</td>
                <td>{{ $p->email ?? '—' }}</td>
                <td class="acciones">
                    <a href="/proveedores/{{ $p->id }}/edit" class="btn btn--ghost btn--sm">Editar</a>
                    <form action="/proveedores/{{ $p->id }}" method="POST" onsubmit="return confirm('¿Eliminar proveedor?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn--danger btn--sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">No hay proveedores registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
document.getElementById('buscar').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#tabla tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endsection
