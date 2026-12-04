<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        $categorias = ['Tenis', 'Camisas', 'Buzos', 'Pantalones', 'Accesorios'];
        $categoria = $this->faker->randomElement($categorias);

        $nombres = [
            'Tenis' => ['Air Max Pulse', 'Air Force 1', 'Dunk Low', 'Pegasus 41', 'Jordan Retro'],
            'Camisas' => ['Dri-FIT Tee', 'Sportswear Club', 'Pro Training Top', 'Court Vision Tee'],
            'Buzos' => ['Tech Fleece Hoodie', 'Club Fleece Crew', 'Phoenix Oversized', 'Air Hoodie'],
            'Pantalones' => ['Tech Fleece Jogger', 'Challenger Short', 'Club Cargo', 'Pro Flex Pant'],
            'Accesorios' => ['Heritage Cap', 'Brasilia Backpack', 'Elite Socks', 'Swoosh Headband'],
        ];

        $tallas = match ($categoria) {
            'Tenis' => $this->faker->randomElement(['38', '39', '40', '41', '42', '43', '44']),
            'Accesorios' => null,
            default => $this->faker->randomElement(['S', 'M', 'L', 'XL']),
        };

        return [
            'nombre' => $this->faker->randomElement($nombres[$categoria]),
            'sku' => strtoupper($this->faker->unique()->bothify('NK-####-??')),
            'categoria' => $categoria,
            'talla' => $tallas,
            'precio' => $this->faker->randomFloat(2, 89900, 899900),
            'stock' => $this->faker->numberBetween(0, 80),
        ];
    }
}
