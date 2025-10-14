<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categorias = ['Electrónicos', 'Ropa', 'Hogar', 'Deportes', 'Libros', 'Juguetes', 'Belleza', 'Automotriz'];
        $marcas = ['Samsung', 'Apple', 'Nike', 'Adidas', 'Sony', 'LG', 'HP', 'Dell', 'Canon', 'Nikon'];
        $estados = ['activo', 'inactivo', 'agotado'];

        return [
            'nombre' => $this->faker->words(3, true),
            'descripcion' => $this->faker->paragraph(2),
            'precio' => $this->faker->randomFloat(2, 10, 1000),
            'stock' => $this->faker->numberBetween(0, 100),
            'categoria' => $this->faker->randomElement($categorias),
            'marca' => $this->faker->randomElement($marcas),
            'imagen' => $this->faker->imageUrl(300, 300, 'products'),
            'estado' => $this->faker->randomElement($estados),
        ];
    }
}
