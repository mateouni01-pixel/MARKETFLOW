<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = DB::table('ventas')
            ->join('clientes', 'ventas.cliente_id', '=', 'clientes.id')
            ->join('metodo_pagos', 'ventas.metodo_pago_id', '=', 'metodo_pagos.id')
            ->where('ventas.empresa_id', auth()->user()->empresa_id)
            ->select('ventas.*', 'clientes.nombre as cliente_nombre', 'metodo_pagos.nombre as metodo_pago_nombre')
            ->orderByDesc('ventas.fecha')
            ->get();

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = DB::table('productos')->where('empresa_id', auth()->user()->empresa_id)->where('stock', '>', 0)->orderBy('nombre')->get();
        $clientes = DB::table('clientes')->where('empresa_id', auth()->user()->empresa_id)->orderBy('nombre')->get();
        $metodosPago = DB::table('metodo_pagos')->orderBy('nombre')->get();

        return view('ventas.create', compact('productos', 'clientes', 'metodosPago'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_nombre' => ['required', 'string', 'min:2', 'max:150'],
            'cliente_ci' => ['required', 'string', 'max:30'],
            'metodo_pago_id' => ['required', 'integer'],
            'items' => ['required', 'json'],
        ]);

        $items = json_decode($request->items, true);

        if (! is_array($items) || count($items) === 0) {
            return back()->with('error', 'Agrega al menos un producto a la venta.');
        }

        try {
            $ventaId = DB::transaction(function () use ($request, $items) {
            $cliente = DB::table('clientes')
                ->where('nit_ci', $request->cliente_ci)
                ->where('empresa_id', auth()->user()->empresa_id)
                ->first();

            if ($cliente) {
                DB::table('clientes')->where('id', $cliente->id)->update([
                    'nombre' => $request->cliente_nombre,
                    'updated_at' => now(),
                ]);
                $clienteId = $cliente->id;
            } else {
                $clienteId = DB::table('clientes')->insertGetId([
                    'empresa_id' => auth()->user()->empresa_id,
                    'nombre' => $request->cliente_nombre,
                    'nit_ci' => $request->cliente_ci,
                    'telefono' => null,
                    'direccion' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $total = 0;
            foreach ($items as $item) {
                $total += $item['subtotal'];
            }

            $ventaId = DB::table('ventas')->insertGetId([
                'empresa_id' => auth()->user()->empresa_id,
                'fecha' => now(),
                'total' => $total,
                'cliente_id' => $clienteId,
                'metodo_pago_id' => $request->metodo_pago_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($items as $item) {
                $producto = DB::table('productos')->where('id', $item['producto_id'])->lockForUpdate()->first();

                if (! $producto || $producto->stock < $item['cantidad']) {
                    throw new \RuntimeException('Stock insuficiente para: '.$item['nombre']);
                }

                DB::table('detalle_ventas')->insert([
                    'venta_id' => $ventaId,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio' => $item['precio'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('productos')
                    ->where('id', $item['producto_id'])
                    ->decrement('stock', $item['cantidad']);
            }

            return $ventaId;
        });
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect('/factura/'.$ventaId);
    }
}
