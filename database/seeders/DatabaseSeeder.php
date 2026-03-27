<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Computer;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Computer::factory()->count(50)->create();
    }
}