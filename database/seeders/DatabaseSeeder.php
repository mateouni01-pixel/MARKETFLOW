<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            MarcaSeeder::class,
            ProveedorSeeder::class,
            MetodoPagoSeeder::class,
            ClienteSeeder::class,
            ProductoSeeder::class,
            UserSeeder::class,
        ]);
    }
}