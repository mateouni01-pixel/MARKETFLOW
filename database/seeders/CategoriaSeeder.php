<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([

            [
                'nombre'=>'Bebidas',
                'descripcion'=>'Productos líquidos'
            ],

            [
                'nombre'=>'Lácteos',
                'descripcion'=>'Leche y derivados'
            ],

            [
                'nombre'=>'Limpieza',
                'descripcion'=>'Productos limpieza'
            ],

            [
                'nombre'=>'Snacks',
                'descripcion'=>'Aperitivos'
            ]

        ]);
    }
}