<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Facturación')</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="container">
        <header class="topbar">
            <a href="/panel" class="topbar__brand">🛒 Facturación SaaS</a>
            <nav class="topbar__nav">
                <a href="/panel" class="btn btn--ghost btn--sm">Panel</a>
                <a href="/productos" class="btn btn--ghost btn--sm">Productos</a>
                <a href="/clientes" class="btn btn--ghost btn--sm">Clientes</a>
                <a href="/proveedores" class="btn btn--ghost btn--sm">Proveedores</a>
                <a href="/ventas" class="btn btn--ghost btn--sm">Ventas</a>
                <a href="/compras" class="btn btn--ghost btn--sm">Compras</a>
                <form action="/logout" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn--ghost btn--sm" style="color: var(--danger); border-color: var(--danger);">Salir</button>
                </form>
            </nav>
        </header>

        @if(session('success'))
            <div class="alert alert--success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert--error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
