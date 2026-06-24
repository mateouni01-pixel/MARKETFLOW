<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = DB::table('clientes')->where('empresa_id', auth()->user()->empresa_id)->orderBy('nombre')->get();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:150'],
            'nit_ci' => ['required', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:200'],
        ]);

        DB::table('clientes')->insert([
            ...$data,
            'empresa_id' => auth()->user()->empresa_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/clientes')->with('success', 'Cliente registrado correctamente.');
    }

    public function edit($id)
    {
        $cliente = DB::table('clientes')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->first();

        if (! $cliente) {
            abort(404);
        }

        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'min:2', 'max:150'],
            'nit_ci' => ['required', 'string', 'max:30'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:200'],
        ]);

        DB::table('clientes')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->update([
            ...$data,
            'updated_at' => now(),
        ]);

        return redirect('/clientes')->with('success', 'Cliente actualizado.');
    }

    public function destroy($id)
    {
        $tieneVentas = DB::table('ventas')->where('cliente_id', $id)->exists();

        if ($tieneVentas) {
            return redirect('/clientes')->with('error', 'No se puede eliminar: el cliente tiene ventas asociadas.');
        }

        DB::table('clientes')
            ->where('id', $id)
            ->where('empresa_id', auth()->user()->empresa_id)
            ->delete();

        return redirect('/clientes')->with('success', 'Cliente eliminado.');
    }
}
