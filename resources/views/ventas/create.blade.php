@extends('layouts.app')

@section('title', 'Ventas POS')

@section('content')
<div class="card">
    <h1>🛒 Punto de venta</h1>
    <p>Completa los datos del cliente y agrega productos. Al finalizar se genera la factura en PDF.</p>

    <form method="POST" action="/ventas" id="formVenta">
        @csrf
        <input type="hidden" name="items" id="items_input" value="[]">

        <div class="form-row">
            <div>
                <label for="cliente_nombre">Nombre completo del cliente *</label>
                <input type="text" id="cliente_nombre" name="cliente_nombre" required placeholder="Ej. Juan Pérez López">
            </div>
            <div>
                <label for="cliente_ci">CI / NIT *</label>
                <input type="text" id="cliente_ci" name="cliente_ci" required placeholder="Ej. 1234567">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label for="cliente_select">O seleccionar cliente existente</label>
                <select id="cliente_select">
                    <option value="">— Nuevo cliente —</option>
                    @foreach($clientes as $c)
                        <option value="{{ $c->id }}" data-nombre="{{ $c->nombre }}" data-ci="{{ $c->nit_ci }}">
                            {{ $c->nombre }} ({{ $c->nit_ci }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="metodo_pago_id">Método de pago *</label>
                <select id="metodo_pago_id" name="metodo_pago_id" required>
                    @foreach($metodosPago as $m)
                        <option value="{{ $m->id }}">{{ $m->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <hr style="border-color:var(--border);margin:1.5rem 0;">

        <label for="producto">Producto</label>
        <select id="producto">
            @foreach($productos as $p)
                <option value="{{ $p->id }}" data-nombre="{{ $p->nombre }}" data-precio="{{ $p->precio_venta }}" data-stock="{{ $p->stock }}">
                    {{ $p->nombre }} — Bs {{ $p->precio_venta }} (Stock: {{ $p->stock }})
                </option>
            @endforeach
        </select>

        <div class="form-row">
            <div>
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" value="1" min="1">
            </div>
            <div style="display:flex;align-items:flex-end;">
                <button type="button" class="btn" onclick="agregar()" style="width:100%;margin-bottom:0.85rem;">Agregar</button>
            </div>
        </div>

        <button type="button" class="btn btn--danger" onclick="limpiar()">Limpiar venta</button>

        <h2 style="margin-top:1.5rem;">Carrito</h2>
        <div id="lista"></div>
        <h2 id="total">Total Bs 0.00</h2>

        <button type="submit" class="btn" style="margin-top:1rem;">Finalizar venta y generar factura</button>
    </form>
</div>

<script>
let items = [];
let total = 0;

document.getElementById('cliente_select').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (!opt.value) return;
    document.getElementById('cliente_nombre').value = opt.dataset.nombre;
    document.getElementById('cliente_ci').value = opt.dataset.ci;
});

function render() {
    document.getElementById('lista').innerHTML = items.map((it, i) => `
        <div class="item-row">${it.nombre} × ${it.cantidad} = Bs ${it.subtotal.toFixed(2)}
        <button type="button" onclick="quitar(${i})" class="btn btn--danger btn--sm" style="float:right;">Quitar</button></div>
    `).join('');
    document.getElementById('total').textContent = 'Total Bs ' + total.toFixed(2);
    document.getElementById('items_input').value = JSON.stringify(items);
}

function agregar() {
    const sel = document.getElementById('producto');
    const opt = sel.options[sel.selectedIndex];
    const stock = Number(opt.dataset.stock);
    const cantidad = Number(document.getElementById('cantidad').value);
    const precio = Number(opt.dataset.precio);

    if (cantidad <= 0) { alert('Cantidad inválida'); return; }

    const yaEnCarrito = items.filter(it => it.producto_id === Number(opt.value)).reduce((s, it) => s + it.cantidad, 0);
    if (yaEnCarrito + cantidad > stock) { alert('Stock insuficiente'); return; }

    const subtotal = precio * cantidad;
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

document.getElementById('formVenta').addEventListener('submit', function(e) {
    if (items.length === 0) { e.preventDefault(); alert('Agrega al menos un producto'); }
});
</script>
@endsection
