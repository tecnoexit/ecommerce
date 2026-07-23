<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $computadoras = Category::create(['name' => 'Computadoras', 'slug' => 'computadoras']);
        $perifericos = Category::create(['name' => 'Periféricos', 'slug' => 'perifericos']);
        $accesorios = Category::create(['name' => 'Accesorios', 'slug' => 'accesorios']);
        $almacenamiento = Category::create(['name' => 'Almacenamiento', 'slug' => 'almacenamiento']);

        $products = [
            ['name' => 'Laptop HP 15"', 'description' => 'Laptop HP con procesador Intel Core i5, 8GB RAM, 256GB SSD.', 'price' => 899.99, 'stock' => 15, 'category_id' => $computadoras->id],
            ['name' => 'Monitor 24"', 'description' => 'Monitor LED Full HD 24 pulgados con panel IPS.', 'price' => 249.99, 'stock' => 20, 'category_id' => $perifericos->id],
            ['name' => 'Mouse Inalámbrico', 'description' => 'Mouse inalámbrico ergonómico con sensor óptico de alta precisión.', 'price' => 25.50, 'stock' => 50, 'category_id' => $perifericos->id],
            ['name' => 'Teclado Mecánico', 'description' => 'Teclado mecánico RGB con switches Cherry MX Blue.', 'price' => 79.99, 'stock' => 30, 'category_id' => $perifericos->id],
            ['name' => 'Auriculares Bluetooth', 'description' => 'Auriculares bluetooth con cancelación de ruido activa.', 'price' => 129.99, 'stock' => 40, 'category_id' => $accesorios->id],
            ['name' => 'Webcam HD', 'description' => 'Cámara web 1080p con micrófono integrado.', 'price' => 59.99, 'stock' => 35, 'category_id' => $accesorios->id],
            ['name' => 'Disco Duro Externo 1TB', 'description' => 'Disco duro externo USB 3.0 de 1TB capacidad.', 'price' => 65.00, 'stock' => 25, 'category_id' => $almacenamiento->id],
            ['name' => 'Cable HDMI 2m', 'description' => 'Cable HDMI 2.1 de 2 metros, soporte 4K.', 'price' => 12.99, 'stock' => 100, 'category_id' => $accesorios->id],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
