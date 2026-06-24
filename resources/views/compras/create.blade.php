@extends('layouts.app')

@section('title', 'Nueva compra')

@section('content')
<div class="card">
    <h1>📥 Registrar compra</h1>
    <p>Al finalizar se incrementará el stock de cada producto.</p>

    <form method="POST" action="/compras" id="formCompra">
        @csrf
        <input type="hidden" name="items" id="items_input" value="[]">

        <label for="proveedor_id">Proveedor *</label>
        <select id="proveedor_id" name="proveedor_id" required>
            <option value="">Seleccionar proveedor</option>
            @foreach($proveedores as $p)
                <option value="{{ $p->id }}">{{ $p->nombre }}</option>
            @endforeach
        </select>

        <label for="producto">Producto</label>
        <select id="producto">
            @foreach($productos as $p)
                <option value="{{ $p->id }}" data-nombre="{{ $p->nombre }}" data-precio="{{ $p->precio_compra }}">
                    {{ $p->nombre }} (compra: Bs {{ $p->precio_compra }})
                </option>
            @endforeach
        </select>

        <div class="form-row">
            <div>
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" value="1" min="1">
            </div>
            <div>
                <label for="precio">Precio compra (Bs)</label>
                <input type="number" id="precio" step="0.01" min="0">
            </div>
        </div>

        <button type="button" class="btn" onclick="agregar()">Agregar producto</button>
        <button type="button" class="btn btn--danger" onclick="limpiar()">Limpiar lista</button>

        <h2 style="margin-top:1.5rem;">Productos de la compra</h2>
        <div id="lista"></div>
        <h2 id="total">Total Bs 0.00</h2>

        <button type="submit" class="btn" style="margin-top:1rem;">Registrar compra</button>
    </form>
</div>

<script>
let items = [];
let total = 0;

function actualizarPrecio() {
    const sel = document.getElementById('producto');
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('precio').value = opt.dataset.precio;
}

document.getElementById('producto').addEventListener('change', actualizarPrecio);
actualizarPrecio();

function render() {
    const lista = document.getElementById('lista');
    lista.innerHTML = items.map((it, i) => `
        <div class="item-row">${it.nombre} × ${it.cantidad} @ Bs ${it.precio.toFixed(2)} = Bs ${it.subtotal.toFixed(2)}
        <button type="button" onclick="quitar(${i})" class="btn btn--danger btn--sm" style="float:right;">Quitar</button></div>
    `).join('');
    document.getElementById('total').textContent = 'Total Bs ' + total.toFixed(2);
    document.getElementById('items_input').value = JSON.stringify(items);
}

function agregar() {
    const sel = document.getElementById('producto');
    const opt = sel.options[sel.selectedIndex];
    const cantidad = Number(document.getElementById('cantidad').value);
    const precio = Number(document.getElementById('precio').value);
    if (cantidad <= 0 || precio < 0) { alert('Cantidad y precio inválidos'); return; }
    const subtotal = cantidad * precio;
    items.push({ producto_id: Number(opt.value), nombre: opt.dataset.nombre, cantidad, precio, subtotal });
    total += subtotal;
    render();
}

function quitar(i) {
    total -= items[i].subtotal;
    items.splice(i, 1);
    render();
}

function limpiar() {
    items = []; total = 0; render();
}

document.getElementById('formCompra').addEventListener('submit', function(e) {
    if (items.length === 0) { e.preventDefault(); alert('Agrega al menos un producto'); }
});
</script>
@endsection
