@extends('layouts.app')

@section('title', 'Panel principal')

@section('content')
<div class="card">
    <h1>Panel del supermercado</h1>
    <p>Bienvenido, <strong>{{ auth()->user()->name }}</strong>. Selecciona un módulo para comenzar.</p>

    <div class="menu-grid">
        <a href="/productos" class="btn">📦 Productos</a>
        <a href="/clientes" class="btn">👥 Clientes</a>
        <a href="/ventas" class="btn">🛒 Ventas / POS</a>
        <a href="/compras" class="btn">📥 Compras</a>
        <a href="/panel" class="btn">📊 Dashboard</a>
    </div>
</div>
@endsection
