<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $empresaId = Auth::user()->empresa_id; // <-- Aislamiento multi-empresa

        // Filtramos los productos y stock del negocio actual
        $productos = DB::table('productos')->where('empresa_id', $empresaId)->count();
        $stock = DB::table('productos')->where('empresa_id', $empresaId)->sum('stock');

        // Filtramos las ventas abiertas de la empresa actual
        $ventasAbiertas = DB::table('ventas')
            ->where('empresa_id', $empresaId)
            ->whereNull('cierre_caja_id');

        $ventasHoy = (clone $ventasAbiertas)->whereDate('fecha', today())->count();
        $ingresosHoy = (clone $ventasAbiertas)->whereDate('fecha', today())->sum('total');

        $porMetodo = DB::table('ventas')
            ->join('metodo_pagos', 'ventas.metodo_pago_id', '=', 'metodo_pagos.id')
            ->where('ventas.empresa_id', $empresaId)
            ->whereNull('ventas.cierre_caja_id')
            ->whereDate('ventas.fecha', today())
            ->select('metodo_pagos.nombre', DB::raw('SUM(ventas.total) as total'))
            ->groupBy('metodo_pagos.nombre')
            ->get();

        $totalEfectivo = $porMetodo->firstWhere('nombre', 'Efectivo')?->total ?? 0;
        $totalQr = $porMetodo->firstWhere('nombre', 'QR')?->total ?? 0;
        $totalTarjeta = $porMetodo->firstWhere('nombre', 'Tarjeta')?->total ?? 0;

        // Mostrar solo los cierres de caja pertenecientes a los usuarios de esta empresa
        $cierres = DB::table('cierres_caja')
            ->join('users', 'cierres_caja.user_id', '=', 'users.id')
            ->where('users.empresa_id', $empresaId)
            ->select('cierres_caja.*', 'users.name as cajero')
            ->orderByDesc('fecha_cierre')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'productos',
            'stock',
            'ventasHoy',
            'ingresosHoy',
            'totalEfectivo',
            'totalQr',
            'totalTarjeta',
            'cierres'
        ));
    }

    public function cierreCaja(Request $request)
    {
        $empresaId = Auth::user()->empresa_id;

        $request->validate([
            'notas' => ['nullable', 'string', 'max:500'],
        ]);

        // Buscar ventas pendientes solo de esta empresa
        $ventasPendientes = DB::table('ventas')
            ->where('empresa_id', $empresaId)
            ->whereNull('cierre_caja_id')
            ->whereDate('fecha', today())
            ->get();

        if ($ventasPendientes->isEmpty()) {
            return back()->with('error', 'No hay ventas del día para cerrar.');
        }

        $porMetodo = DB::table('ventas')
            ->join('metodo_pagos', 'ventas.metodo_pago_id', '=', 'metodo_pagos.id')
            ->where('ventas.empresa_id', $empresaId)
            ->whereNull('ventas.cierre_caja_id')
            ->whereDate('ventas.fecha', today())
            ->select('metodo_pagos.nombre', DB::raw('SUM(ventas.total) as total'))
            ->groupBy('metodo_pagos.nombre')
            ->get();

        $totalEfectivo = $porMetodo->firstWhere('nombre', 'Efectivo')?->total ?? 0;
        $totalQr = $porMetodo->firstWhere('nombre', 'QR')?->total ?? 0;
        $totalTarjeta = $porMetodo->firstWhere('nombre', 'Tarjeta')?->total ?? 0;
        $totalGeneral = $ventasPendientes->sum('total');

        DB::transaction(function () use ($request, $ventasPendientes, $totalEfectivo, $totalQr, $totalTarjeta, $totalGeneral, $empresaId) {
            $cierreId = DB::table('cierres_caja')->insertGetId([
                'user_id' => Auth::id(),
                'total_efectivo' => $totalEfectivo,
                'total_qr' => $totalQr,
                'total_tarjeta' => $totalTarjeta,
                'total_general' => $totalGeneral,
                'cantidad_ventas' => $ventasPendientes->count(),
                'notas' => $request->notas,
                'fecha_cierre' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Actualizamos solo las ventas de la empresa en cuestión
            DB::table('ventas')
                ->where('empresa_id', $empresaId)
                ->whereNull('cierre_caja_id')
                ->whereDate('fecha', today())
                ->update([
                    'cierre_caja_id' => $cierreId,
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Cierre de caja realizado. Total depositado: Bs '.number_format($totalGeneral, 2));
    }
}