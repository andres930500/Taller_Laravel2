<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $techCategories = [
            ['name' => 'Laptops', 'description' => 'Portable computers for work and study.'],
            ['name' => 'Desktop PCs', 'description' => 'High-performance desktop computers.'],
            ['name' => 'Gaming PCs', 'description' => 'Computers designed for modern gaming.'],
            ['name' => 'Workstations', 'description' => 'Professional computers for heavy workloads.'],
            ['name' => 'Monitors', 'description' => 'Display devices for computers and setups.'],
            ['name' => 'Peripherals', 'description' => 'Input and output accessories for computers.'],
            ['name' => 'Storage Devices', 'description' => 'SSDs, HDDs and external storage solutions.'],
            ['name' => 'Networking', 'description' => 'Routers, switches and connectivity hardware.'],
            ['name' => 'Components', 'description' => 'Internal parts like RAM, CPU and GPUs.'],
            ['name' => 'Accessories', 'description' => 'Cables, stands and other useful add-ons.'],
        ];

        $category = fake()->unique()->randomElement($techCategories);

        return [
            'name' => $category['name'],
            'description' => $category['description'],
            'status' => fake()->boolean(85),
            'display_order' => fake()->numberBetween(1, 50),
        ];
    }
}
