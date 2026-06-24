<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('productos')->insert([

            [
                'codigo'=>'P001',
                'nombre'=>'Coca Cola 2L',
                'precio_venta'=>15,
                'precio_compra'=>10,
                'stock'=>100,
                'stock_minimo'=>10,
                'categoria_id'=>1,
                'marca_id'=>1,
                'proveedor_id'=>1
            ],

            [
                'codigo'=>'P002',
                'nombre'=>'Leche Pil',
                'precio_venta'=>8,
                'precio_compra'=>5,
                'stock'=>50,
                'stock_minimo'=>5,
                'categoria_id'=>2,
                'marca_id'=>2,
                'proveedor_id'=>1
            ]

        ]);
    }
}