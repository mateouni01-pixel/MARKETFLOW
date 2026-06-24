<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = DB::table('productos')
        ->where('empresa_id', auth()->user()->empresa_id)
        ->get();

        return view(
            'productos.index',
            compact('productos')
        );
    }

    public function create()
    {
        $categorias =
        DB::table('categorias')
        ->where('empresa_id', auth()->user()->empresa_id)
        ->orWhereNull('empresa_id') // In case there are global categories
        ->get();

        $marcas =
        DB::table('marcas')
        ->get();

        $proveedores =
        DB::table('proveedors')
        ->where('empresa_id', auth()->user()->empresa_id)
        ->get();

        return view(
            'productos.create',
            compact(
                'categorias',
                'marcas',
                'proveedores'
            )
        );
    }

    public function store(Request $request)
    {
        DB::table('productos')->insert([
            'empresa_id' => auth()->user()->empresa_id,
            'codigo'=>$request->codigo,

            'nombre'=>$request->nombre,

            'precio_venta'=>$request->precio_venta,

            'precio_compra'=>$request->precio_compra,

            'stock'=>$request->stock,

            'stock_minimo'=>$request->stock_minimo,

            'categoria_id'=>$request->categoria_id,

            'marca_id'=>$request->marca_id,

            'proveedor_id'=>$request->proveedor_id

        ]);

        return redirect('/productos');
    }
    public function destroy($id)
    {
        DB::table('productos')
        ->where('id',$id)
        ->where('empresa_id', auth()->user()->empresa_id)
        ->delete();

        return redirect('/productos');
    }
    public function edit($id)
{
    $producto = DB::table('productos')
    ->where('id',$id)
    ->where('empresa_id', auth()->user()->empresa_id)
    ->first();

    $categorias =
    DB::table('categorias')
    ->where('empresa_id', auth()->user()->empresa_id)
    ->orWhereNull('empresa_id')
    ->get();

    return view(
        'productos.edit',
        compact('producto', 'categorias')
    );
}

    public function update(
    Request $request,
    $id
    )
    {
        DB::table('productos')
        ->where('id',$id)
        ->where('empresa_id', auth()->user()->empresa_id)
        ->update([

        'nombre'=>$request->nombre,

        'precio_venta'=>$request->precio_venta,

        'stock'=>$request->stock,
        
        'categoria_id'=>$request->categoria_id

        ]);

        return redirect(
        '/productos'
        );

    }

    public function storeCategoria(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $id = DB::table('categorias')->insertGetId([
            'nombre' => $request->nombre,
            'empresa_id' => auth()->user()->empresa_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'id' => $id,
            'nombre' => $request->nombre
        ]);
    }
}