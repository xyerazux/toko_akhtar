<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_produk' => strtoupper(fake()->unique()->bothify('PRD-###')),
            'nama_produk' => fake()->words(2, true),
            'kategori' => fake()->randomElement(['Makanan', 'Minuman', 'Alat Tulis', 'Elektronik', 'Lainnya']),
            'harga' => fake()->numberBetween(5000, 250000),
            'stok' => fake()->numberBetween(0, 100),
            'deskripsi' => fake()->optional()->sentence(),
        ];
    }
}
