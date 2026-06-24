<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProveedorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('proveedors')->insert([
            [
                'nombre' => 'Distribuidora Central',
                'telefono' => '70000004',
                'direccion' => 'Santa Cruz',
                'email' => 'central@gmail.com'
            ],
            [
                'nombre' => 'Proveedor Express',
                'telefono' => '70000005',
                'direccion' => 'La Paz',
                'email' => 'express@gmail.com'
            ]
        ]);
    }
}
