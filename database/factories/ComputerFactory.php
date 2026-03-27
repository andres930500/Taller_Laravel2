<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ComputerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'computer_brand' => fake()->randomElement(['Dell', 'HP', 'Lenovo', 'Asus', 'Acer']),
            'computer_model' => fake()->bothify('Model-###'),
            'computer_price' => fake()->randomFloat(2, 500, 5000),
            'computer_ram_size' => fake()->randomElement([4, 8, 16, 32, 64]),
            'computer_is_laptop' => fake()->boolean(),
        ];
    }
}