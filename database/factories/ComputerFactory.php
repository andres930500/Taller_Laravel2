<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComputerFactory extends Factory
{
    public function definition(): array
    {
        $categoryId = Category::inRandomOrder()->first()->id;

        return [
            'category_id' => $categoryId,
            'computer_brand' => fake()->randomElement(['Dell', 'HP', 'Lenovo', 'Asus', 'Acer']),
            'computer_model' => fake()->bothify('Model-###'),
            'barcode' => fake()->unique()->ean13(),
            'computer_price' => fake()->randomFloat(2, 500, 5000),
            'computer_ram_size' => fake()->randomElement([4, 8, 16, 32, 64]),
            'computer_is_laptop' => fake()->boolean(),
        ];
    }
}