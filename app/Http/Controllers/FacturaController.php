<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class FacturaController extends Controller
{
    public function generar($id)
    {
        $venta = DB::table('ventas')
            ->join('clientes', 'ventas.cliente_id', '=', 'clientes.id')
            ->join('metodo_pagos', 'ventas.metodo_pago_id', '=', 'metodo_pagos.id')
            ->where('ventas.id', $id)
            ->where('ventas.empresa_id', auth()->user()->empresa_id)
            ->select(
                'ventas.*',
                'clientes.nombre as cliente_nombre',
                'clientes.nit_ci as cliente_ci',
                'metodo_pagos.nombre as metodo_pago'
            )
            ->first();

        if (! $venta) {
            abort(404);
        }

        $detalles = DB::table('detalle_ventas')
            ->join('productos', 'detalle_ventas.producto_id', '=', 'productos.id')
            ->where('detalle_ventas.venta_id', $id)
            ->select(
                'productos.nombre',
                'productos.codigo',
                'detalle_ventas.cantidad',
                'detalle_ventas.precio',
                'detalle_ventas.subtotal'
            )
            ->get();

        $pdf = Pdf::loadView('factura.pdf', compact('venta', 'detalles'));

        return $pdf->download('factura_'.$id.'.pdf');
    }
}
