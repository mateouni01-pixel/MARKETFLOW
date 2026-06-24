@extends('layouts.app')

@section('title', 'Editar producto')

@section('content')
<div class="card" style="max-width:700px;">
    <h1>Editar producto</h1>
    <form method="POST" action="/productos/{{ $producto->id }}">
        @csrf @method('PUT')
        <label for="nombre">Nombre</label>
        <input id="nombre" name="nombre" value="{{ $producto->nombre }}" required>

        <label for="precio_venta">Precio venta</label>
        <input id="precio_venta" name="precio_venta" type="number" step="0.01" value="{{ $producto->precio_venta }}" required>

        <label for="stock">Stock</label>
        <input id="stock" name="stock" type="number" value="{{ $producto->stock }}" required>

        <label>Categoría</label>
        <div style="display:flex; gap:10px; margin-bottom:15px; align-items:center;">
            <div id="categoria_select_container" style="flex:1; margin:0;">
                <select id="categoria_id" name="categoria_id" required style="width:100%; margin:0;">
                    @foreach($categorias as $c)
                        <option value="{{ $c->id }}" {{ $c->id == $producto->categoria_id ? 'selected' : '' }}>{{ $c->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div id="categoria_input_container" style="display:none; flex:1; margin:0;">
                <input type="text" id="nueva_categoria" placeholder="Nombre de nueva categoría" style="width:100%; margin:0;">
            </div>
            <button type="button" class="btn btn--ghost" id="toggle_categoria_btn" style="margin:0;">Añadir nueva</button>
            <button type="button" class="btn" id="guardar_categoria_btn" style="display:none; margin:0;">Guardar</button>
        </div>

        <button type="submit" class="btn">Actualizar</button>
    </form>
</div>

<script>
    const toggleBtn = document.getElementById('toggle_categoria_btn');
    const selectContainer = document.getElementById('categoria_select_container');
    const inputContainer = document.getElementById('categoria_input_container');
    const selectEl = document.getElementById('categoria_id');
    const inputEl = document.getElementById('nueva_categoria');
    const guardarBtn = document.getElementById('guardar_categoria_btn');

    let mode = 'select'; // 'select' | 'new'

    toggleBtn.addEventListener('click', () => {
        if (mode === 'select') {
            mode = 'new';
            selectContainer.style.display = 'none';
            inputContainer.style.display = 'block';
            toggleBtn.style.display = 'none';
            guardarBtn.style.display = 'block';
            selectEl.removeAttribute('required');
        }
    });

    guardarBtn.addEventListener('click', async () => {
        const nombre = inputEl.value.trim();
        if (!nombre) return alert('El nombre de la categoría es requerido.');

        guardarBtn.disabled = true;
        guardarBtn.textContent = 'Guardando...';

        try {
            const response = await fetch('/categorias/ajax', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ nombre })
            });
            const data = await response.json();

            if (data.success) {
                // Agregar al select
                const option = document.createElement('option');
                option.value = data.id;
                option.textContent = data.nombre;
                option.selected = true;
                selectEl.appendChild(option);

                // Volver a modo select
                mode = 'select';
                inputEl.value = '';
                selectContainer.style.display = 'block';
                inputContainer.style.display = 'none';
                toggleBtn.style.display = 'block';
                guardarBtn.style.display = 'none';
                selectEl.setAttribute('required', 'required');
            } else {
                alert('Error al guardar categoría');
            }
        } catch (e) {
            console.error(e);
            alert('Error al guardar categoría');
        } finally {
            guardarBtn.disabled = false;
            guardarBtn.textContent = 'Guardar';
        }
    });
</script>
@endsection
