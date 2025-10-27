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
        return [
            'categoria_id' => $this->faker->numberBetween(1, 10), // se asignara un id de categoria aleatorio de 1 a 10
            'codigo' => $this->faker->unique()->numerify('#####'),
            'nombre' => $this->faker->word(),
            'descripcion' => $this->faker->sentence(),
            'imagen' => $this->faker->imageUrl(640, 480, 'products'),
            'precio_compra' => $this->faker->randomFloat(2, 10, 1000),
            'precio_venta' => $this->faker->randomFloat(2, 15, 1500),
            'stock_minimo' => $this->faker->numberBetween(1, 10),
            'stock_maximo' => $this->faker->numberBetween(20, 100),
            'unidad_medida' => $this->faker->randomElement(['unidad', 'kilogramo', 'litro', 'gramo', 'pieza',
             'metro', 'centimetro', 'mililitro' , 'yarda', 'galón', 'onza',]),
            'estado' => $this->faker->randomElement(['1', '0']),
        ];
    }
}
