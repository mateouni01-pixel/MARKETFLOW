<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodoPagoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('metodo_pagos')->insert([
            ['nombre' => 'Efectivo'],
            ['nombre' => 'QR'],
            ['nombre' => 'Tarjeta']
        ]);
    }
}