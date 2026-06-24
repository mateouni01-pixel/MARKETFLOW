<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = DB::table('proveedors')
            ->where('empresa_id', auth()->user()->empresa_id)
            ->orderBy('nombre')
            ->get();

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'email' => ['nullable', 'email', 'max:100'],
        ]);

        DB::table('proveedors')->insert([
            ...$data,
            'empresa_id' => auth()->user()->empresa_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/proveedores')->with('success', 'Proveedor registrado correctamente.');
    }

    public function edit($id)
    {
        $proveedor = DB::table('proveedors')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->first();

        if (! $proveedor) {
            abort(404);
        }

        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'email' => ['nullable', 'email', 'max:100'],
        ]);

        DB::table('proveedors')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->update([
                ...$data,
                'updated_at' => now(),
            ]);

        return redirect('/proveedores')->with('success', 'Proveedor actualizado.');
    }

    public function destroy($id)
    {
        $tieneProductos = DB::table('productos')->where('proveedor_id', $id)->exists();

        if ($tieneProductos) {
            return redirect('/proveedores')->with('error', 'No se puede eliminar: el proveedor tiene productos asociados.');
        }

        DB::table('proveedors')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->delete();

        return redirect('/proveedores')->with('success', 'Proveedor eliminado.');
    }
}
