<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('clientes')->insert([

            [
                'nombre'=>'Juan Perez',
                'nit_ci'=>'123456',
                'telefono'=>'70000001',
                'direccion'=>'Santa Cruz'
            ],

            [
                'nombre'=>'Maria Gomez',
                'nit_ci'=>'654321',
                'telefono'=>'70000002',
                'direccion'=>'La Paz'
            ],

            [
                'nombre'=>'Carlos Rojas',
                'nit_ci'=>'111222',
                'telefono'=>'70000003',
                'direccion'=>'Cochabamba'
            ]

        ]);
    }
}