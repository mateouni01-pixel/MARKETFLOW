@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="card">
    <div class="topbar" style="margin-bottom:1rem;">
        <h1 style="margin:0;">👥 Clientes</h1>
        <a href="/clientes/create" class="btn">+ Nuevo cliente</a>
    </div>

    <input type="text" class="buscar" id="buscar" placeholder="Buscar por nombre o CI...">

    <table id="tabla">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>CI / NIT</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clientes as $c)
            <tr>
                <td>{{ $c->nombre }}</td>
                <td>{{ $c->nit_ci }}</td>
                <td>{{ $c->telefono ?? '—' }}</td>
                <td>{{ $c->direccion ?? '—' }}</td>
                <td class="acciones">
                    <a href="/clientes/{{ $c->id }}/edit" class="btn btn--ghost btn--sm">Editar</a>
                    <form action="/clientes/{{ $c->id }}" method="POST" onsubmit="return confirm('¿Eliminar cliente?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn--danger btn--sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">No hay clientes registrados.</td></tr>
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
