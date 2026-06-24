@extends('layouts.app')

@section('title', 'Productos')

@section('content')
<div class="card">
    <div class="topbar" style="margin-bottom:1rem;">
        <h1 style="margin:0;">📦 Productos</h1>
        <a href="/productos/create" class="btn">+ Agregar producto</a>
    </div>

    <input type="text" id="buscar" class="buscar" placeholder="Buscar producto...">

    <table id="tabla">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->codigo }}</td>
                <td>{{ $p->nombre }}</td>
                <td>Bs {{ $p->precio_venta }}</td>
                <td>{{ $p->stock }}</td>
                <td class="acciones">
                    <a href="/productos/{{ $p->id }}/edit" class="btn btn--ghost btn--sm">Editar</a>
                    <form action="/productos/{{ $p->id }}" method="POST" onsubmit="return confirm('¿Eliminar?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn--danger btn--sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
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
