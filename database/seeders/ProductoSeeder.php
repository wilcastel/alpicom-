<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear 50 productos de prueba
        Producto::factory(50)->create();
        
        // Crear algunos productos específicos para ejemplos
        Producto::create([
            'nombre' => 'iPhone 15 Pro',
            'descripcion' => 'El último iPhone con cámara profesional y chip A17 Pro',
            'precio' => 999.99,
            'stock' => 25,
            'categoria' => 'Electrónicos',
            'marca' => 'Apple',
            'imagen' => 'https://via.placeholder.com/300x300/007AFF/FFFFFF?text=iPhone',
            'estado' => 'activo'
        ]);

        Producto::create([
            'nombre' => 'Samsung Galaxy S24',
            'descripcion' => 'Smartphone Android con IA integrada y cámara de 200MP',
            'precio' => 899.99,
            'stock' => 0,
            'categoria' => 'Electrónicos',
            'marca' => 'Samsung',
            'imagen' => 'https://via.placeholder.com/300x300/1F2937/FFFFFF?text=Galaxy',
            'estado' => 'agotado'
        ]);

        Producto::create([
            'nombre' => 'Nike Air Max 270',
            'descripcion' => 'Zapatillas deportivas con tecnología Air Max',
            'precio' => 150.00,
            'stock' => 45,
            'categoria' => 'Ropa',
            'marca' => 'Nike',
            'imagen' => 'https://via.placeholder.com/300x300/FF6B35/FFFFFF?text=Nike',
            'estado' => 'activo'
        ]);
    }
}
