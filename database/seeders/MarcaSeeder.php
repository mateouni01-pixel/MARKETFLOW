<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarcaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('marcas')->insert([

            ['nombre'=>'Coca Cola'],

            ['nombre'=>'Pil'],

            ['nombre'=>'Fino'],

            ['nombre'=>'Pepsi']

        ]);
    }
}