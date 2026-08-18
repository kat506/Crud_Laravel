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
                'name' => 'iPhone 15 Pro Max',
                'category' => 'Electrónica',
                'price' => 1299.99,
                'stock' => 12,
            ],
            [
                'name' => 'MacBook Pro 14" M3',
                'category' => 'Electrónica',
                'price' => 1999.00,
                'stock' => 5,
            ],
            [
                'name' => 'Auriculares Sony WH-1000XM5',
                'category' => 'Electrónica',
                'price' => 349.99,
                'stock' => 0, // Sin stock
            ],
            [
                'name' => 'Teclado Mecánico Keychron K2',
                'category' => 'Electrónica',
                'price' => 99.50,
                'stock' => 20,
            ],
            [
                'name' => 'Zapatillas Deportivas Nike Air Max',
                'category' => 'Calzado',
                'price' => 120.00,
                'stock' => 8,
            ],
            [
                'name' => 'Camiseta de Algodón Premium',
                'category' => 'Ropa',
                'price' => 25.99,
                'stock' => 50,
            ],
            [
                'name' => 'Cafetera Express Oster',
                'category' => 'Hogar y Cocina',
                'price' => 189.90,
                'stock' => 3, // Stock bajo
            ],
            [
                'name' => 'Lámpara de Escritorio LED Inteligente',
                'category' => 'Hogar y Cocina',
                'price' => 45.00,
                'stock' => 15,
            ],
            [
                'name' => 'Libro "Cien Años de Soledad"',
                'category' => 'Libros',
                'price' => 18.50,
                'stock' => 25,
            ],
            [
                'name' => 'Termo Stanley Classic 1L',
                'category' => 'Hogar y Cocina',
                'price' => 89.99,
                'stock' => 2, // Stock bajo
            ],
            [
                'name' => 'Botella de Agua Deportiva de Acero',
                'category' => 'Deportes',
                'price' => 15.00,
                'stock' => 10,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
