<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index()
    {
        $compras = DB::table('compras')
            ->join('proveedors', 'compras.proveedor_id', '=', 'proveedors.id')
            ->where('compras.empresa_id', auth()->user()->empresa_id)
            ->select('compras.*', 'proveedors.nombre as proveedor_nombre')
            ->orderByDesc('compras.fecha')
            ->get();

        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        $productos = DB::table('productos')->where('empresa_id', auth()->user()->empresa_id)->orderBy('nombre')->get();
        $proveedores = DB::table('proveedors')->where('empresa_id', auth()->user()->empresa_id)->orderBy('nombre')->get();

        return view('compras.create', compact('productos', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor_id' => ['required', 'integer'],
            'items' => ['required', 'json'],
        ]);

        $items = json_decode($request->items, true);

        if (! is_array($items) || count($items) === 0) {
            return back()->with('error', 'Agrega al menos un producto a la compra.');
        }

        DB::transaction(function () use ($request, $items) {
            $total = 0;

            foreach ($items as $item) {
                $total += $item['subtotal'];
            }

            $compraId = DB::table('compras')->insertGetId([
                'empresa_id' => auth()->user()->empresa_id,
                'fecha' => now(),
                'total' => $total,
                'proveedor_id' => $request->proveedor_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($items as $item) {
                DB::table('detalle_compras')->insert([
                    'compra_id' => $compraId,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $item['cantidad'],
                    'precio_compra' => $item['precio'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('productos')
                    ->where('id', $item['producto_id'])
                    ->increment('stock', $item['cantidad']);
            }
        });

        return redirect('/compras')->with('success', 'Compra registrada y stock actualizado.');
    }

    public function edit($id)
    {
        $compra = DB::table('compras')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->first();

        if (!$compra) {
            abort(404);
        }

        $detalles = DB::table('detalle_compras')
            ->join('productos', 'detalle_compras.producto_id', '=', 'productos.id')
            ->where('detalle_compras.compra_id', $id)
            ->select('detalle_compras.*', 'productos.nombre as producto_nombre')
            ->get();

        $proveedores = DB::table('proveedors')->where('empresa_id', auth()->user()->empresa_id)->orderBy('nombre')->get();

        return view('compras.edit', compact('compra', 'detalles', 'proveedores'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'proveedor_id' => ['required', 'integer'],
        ]);

        $compra = DB::table('compras')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->first();

        if (!$compra) {
            abort(404);
        }

        DB::table('compras')
            ->where('id', $id)
            ->update([
                'proveedor_id' => $request->proveedor_id,
                'updated_at' => now(),
            ]);

        return redirect('/compras')->with('success', 'Compra actualizada correctamente (Solo proveedor, stock inmutable).');
    }
}
