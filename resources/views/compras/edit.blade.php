@extends('layouts.app')

@section('title', 'Editar compra')

@section('content')
<div class="card">
    <h1>✏️ Editar compra #{{ $compra->id }}</h1>
    <p>Solo puedes modificar el proveedor. El detalle de productos y el stock no pueden alterarse manualmente para mantener la consistencia.</p>

    <form method="POST" action="/compras/{{ $compra->id }}">
        @csrf
        @method('PUT')

        <label for="proveedor_id">Proveedor *</label>
        <select id="proveedor_id" name="proveedor_id" required>
            <option value="">Seleccionar proveedor</option>
            @foreach($proveedores as $p)
                <option value="{{ $p->id }}" {{ $compra->proveedor_id == $p->id ? 'selected' : '' }}>{{ $p->nombre }}</option>
            @endforeach
        </select>

        <h2 style="margin-top:1.5rem;">Productos comprados (Solo lectura)</h2>
        <div id="lista">
            @foreach($detalles as $d)
            <div class="item-row" style="background-color: var(--bg); border: 1px solid var(--border); border-radius: var(--radius); padding: 0.75rem; margin-bottom: 0.5rem; display: flex; justify-content: space-between; align-items: center;">
                <span>{{ $d->producto_nombre }} &times; {{ $d->cantidad }} @ Bs {{ number_format($d->precio_compra, 2) }}</span>
                <strong>Bs {{ number_format($d->subtotal, 2) }}</strong>
            </div>
            @endforeach
        </div>
        
        <h2 id="total">Total Bs {{ number_format($compra->total, 2) }}</h2>

        <div style="margin-top: 1.5rem;">
            <button type="submit" class="btn">Guardar cambios</button>
            <a href="/compras" class="btn" style="background-color: #6c757d;">Cancelar</a>
        </div>
    </form>
</div>
@endsection
