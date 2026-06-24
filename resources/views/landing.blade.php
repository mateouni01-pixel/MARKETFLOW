<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facturación SaaS — Supermercados</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .landing-hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem 1rem;
        }
        .landing-hero h1 { font-size: clamp(1.8rem, 5vw, 2.8rem); max-width: 18ch; margin: 0 auto 1rem; }
        .landing-hero p { max-width: 52ch; margin: 0 auto 1.5rem; font-size: 1.05rem; }
        .landing-actions { display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap; }
        .landing-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        .landing-feat {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            text-align: left;
        }
        .landing-feat h3 { color: var(--accent); font-size: 1rem; margin-bottom: 0.35rem; }
        .landing-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        .landing-nav .brand { font-weight: 700; color: var(--accent); }
    </style>
</head>
<body>
    <nav class="landing-nav">
        <span class="brand">🛒 Facturación SaaS</span>
        <div style="display:flex;gap:0.5rem;">
            <a href="/login" class="btn btn--ghost btn--sm">Iniciar sesión</a>
            <a href="/register" class="btn btn--sm">Registrarse</a>
        </div>
    </nav>

    <section class="landing-hero">
        <div>
            <h1>Facturación e inventario para tu supermercado</h1>
            <p>Controla ventas, compras, clientes y cierre de caja en un solo sistema. Rápido, simple y listo para usar.</p>
            <div class="landing-actions">
                <a href="/register" class="btn">Crear cuenta gratis</a>
                <a href="/login" class="btn btn--ghost">Ya tengo cuenta</a>
            </div>

            <div class="landing-features">
                <div class="landing-feat">
                    <h3>🧾 Facturación POS</h3>
                    <p>Emite facturas con CI, nombre del cliente y detalle de productos.</p>
                </div>
                <div class="landing-feat">
                    <h3>📦 Inventario</h3>
                    <p>Stock actualizado con cada venta y compra registrada.</p>
                </div>
                <div class="landing-feat">
                    <h3>💰 Cierre de caja</h3>
                    <p>Deposita las ganancias del día por efectivo, QR y tarjeta.</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
