@extends('layouts.app')

@section('title', 'Historial de Ventas')

@section('content')
<div class="card">
    <div class="topbar" style="margin-bottom:1rem; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="margin:0;">🛒 Historial de Ventas</h1>
        <a href="/ventas/create" class="btn" style="padding: 0.75rem 1.5rem; font-size: 1.1rem; font-weight: bold;">+ Nueva Venta</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Método de Pago</th>
                <th>Total (Bs)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ventas as $v)
            <tr>
                <td>{{ $v->id }}</td>
                <td>{{ \Carbon\Carbon::parse($v->fecha)->format('d/m/Y H:i') }}</td>
                <td>{{ $v->cliente_nombre }}</td>
                <td>{{ $v->metodo_pago_nombre }}</td>
                <td>{{ number_format($v->total, 2) }}</td>
                <td>
                    <a href="/factura/{{ $v->id }}" class="btn btn--sm" target="_blank">🖨️ Imprimir Factura</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6">No hay ventas registradas en el historial.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
