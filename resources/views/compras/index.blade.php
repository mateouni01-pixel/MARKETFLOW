@extends('layouts.app')

@section('title', 'Compras')

@section('content')
<div class="card">
    <div class="topbar" style="margin-bottom:1rem;">
        <h1 style="margin:0;">📥 Compras</h1>
        <a href="/compras/create" class="btn">+ Nueva compra</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Proveedor</th>
                <th>Total (Bs)</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($compras as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ \Carbon\Carbon::parse($c->fecha)->format('d/m/Y H:i') }}</td>
                <td>{{ $c->proveedor_nombre }}</td>
                <td>{{ number_format($c->total, 2) }}</td>
                <td>
                    <a href="/compras/{{ $c->id }}/edit" class="btn btn--sm">Editar</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">No hay compras registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
