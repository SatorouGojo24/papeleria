<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Setting;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Usuario de Prueba',
            'email' => 'test@papeleria.com',
            'password' => Hash::make('password'),
        ]);

        $productos = [
            ['name' => 'Lápiz HB', 'description' => 'Lápiz de madera con goma.', 'stock' => 100],
            ['name' => 'Cuaderno Profesional', 'description' => 'Cuaderno rayado de 100 hojas.', 'stock' => 50],
            ['name' => 'Bolígrafo Azul', 'description' => 'Bolígrafo de tinta azul punto medio.', 'stock' => 200],
            ['name' => 'Goma de Borrar', 'description' => 'Goma blanca para lápiz.', 'stock' => 150],
            ['name' => 'Marcador Fluorescente', 'description' => 'Marcador color amarillo.', 'stock' => 80],
            ['name' => 'Regla de Plástico 30cm', 'description' => 'Regla transparente.', 'stock' => 40],
            ['name' => 'Tijeras Escolares', 'description' => 'Tijeras punta roma para niños.', 'stock' => 30],
            ['name' => 'Pegamento en Barra', 'description' => 'Pegamento no tóxico 20g.', 'stock' => 60],
            ['name' => 'Paquete de Hojas A4', 'description' => '500 hojas blancas multiusos.', 'stock' => 20],
            ['name' => 'Lápices de Colores', 'description' => 'Caja con 12 colores de madera.', 'stock' => 25],
        ];

        foreach ($productos as $producto) {
            Product::create($producto);
        }

        Setting::create([
            'key' => 'emergency_open',
            'value' => '1',
        ]);
    }
}
