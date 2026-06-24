@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <h1>📊 Registro</h1>
    <p>Resumen del supermercado y cierre de caja del turno actual.</p>

    <div class="grid-stats">
        <div class="stat-card">
            <div class="stat-card__label">Productos registrados</div>
            <div class="stat-card__value">{{ $productos }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label">Stock total</div>
            <div class="stat-card__value">{{ $stock }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label">Ventas hoy (sin cerrar)</div>
            <div class="stat-card__value">{{ $ventasHoy }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label">Ingresos hoy (sin cerrar)</div>
            <div class="stat-card__value">Bs {{ number_format($ingresosHoy, 2) }}</div>
        </div>
    </div>

    <div class="cierre-box">
        <h2>💰 Cierre de caja — Turno de hoy</h2>
        <p>Al cerrar caja, las ventas del día quedan archivadas y los contadores se reinician para el próximo turno.</p>

        <div class="grid-stats" style="margin-top:1rem;">
            <div class="stat-card">
                <div class="stat-card__label">Efectivo</div>
                <div class="stat-card__value" style="font-size:1.3rem;">Bs {{ number_format($totalEfectivo, 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__label">QR</div>
                <div class="stat-card__value" style="font-size:1.3rem;">Bs {{ number_format($totalQr, 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__label">Tarjeta</div>
                <div class="stat-card__value" style="font-size:1.3rem;">Bs {{ number_format($totalTarjeta, 2) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__label">Total a depositar</div>
                <div class="stat-card__value">Bs {{ number_format($ingresosHoy, 2) }}</div>
            </div>
        </div>

        @if($ventasHoy > 0)
        <form method="POST" action="/panel/cierre" style="margin-top:1.25rem;" onsubmit="return confirm('¿Confirmar cierre de caja? Las ventas de hoy quedarán archivadas.')">
            @csrf
            <label for="notas">Notas del cierre (opcional)</label>
            <textarea id="notas" name="notas" rows="2" placeholder="Ej. Depósito realizado en banco X"></textarea>
            <button type="submit" class="btn">Cerrar caja y depositar</button>
        </form>
        @else
        <p style="margin-top:1rem;color:var(--muted);">No hay ventas pendientes de cierre para hoy.</p>
        @endif
    </div>

    <div class="historial">
        <h2>Historial de cierres</h2>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cajero</th>
                    <th>Ventas</th>
                    <th>Efectivo</th>
                    <th>QR</th>
                    <th>Tarjeta</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cierres as $c)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($c->fecha_cierre)->format('d/m/Y H:i') }}</td>
                    <td>{{ $c->cajero }}</td>
                    <td>{{ $c->cantidad_ventas }}</td>
                    <td>Bs {{ number_format($c->total_efectivo, 2) }}</td>
                    <td>Bs {{ number_format($c->total_qr, 2) }}</td>
                    <td>Bs {{ number_format($c->total_tarjeta, 2) }}</td>
                    <td><strong>Bs {{ number_format($c->total_general, 2) }}</strong></td>
                </tr>
                @empty
                <tr><td colspan="7">Aún no hay cierres registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
