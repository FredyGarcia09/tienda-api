<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Gamer Pro 15',
                'description' => 'Procesador 8 núcleos, 16GB RAM, SSD 512GB NVMe.',
                'price' => 18500.00,
                'stock' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Mouse Inalámbrico Ergonómico',
                'description' => 'Sensor óptico 4000 DPI con batería recargable.',
                'price' => 450.50,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Teclado Mecánico RGB',
                'description' => 'Switches mecánicos táctiles con retroiluminación configurable.',
                'price' => 1200.00,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Monitor UltraWide 29"',
                'description' => 'Panel IPS Full HD con tasa de refresco de 100Hz.',
                'price' => 4300.00,
                'stock' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Memoria RAM DDR4 16GB',
                'description' => 'Módulo de memoria 3200MHz CL16 para PC de escritorio.',
                'price' => 850.00,
                'stock' => 30,
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}