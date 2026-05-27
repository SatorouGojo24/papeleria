<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('products')->insert([
            [
                'name' => 'Lápiz de Grafito',
                'description' => 'Lápiz HB con goma de borrar.',
                'price' => 0.50,
                'stock' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cuaderno Profesional',
                'description' => 'Cuaderno de 100 hojas de rayas.',
                'price' => 2.50,
                'stock' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bolígrafo Azul',
                'description' => 'Bolígrafo de punta fina color azul.',
                'price' => 1.00,
                'stock' => 200,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}