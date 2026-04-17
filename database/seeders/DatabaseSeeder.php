<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Computer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiamos primero para poder correr db:seed varias veces sin choques de unique o llaves foraneas.
        Computer::query()->delete();
        Category::query()->delete();

        // Ojo: correr primero el de categorias para que no falle por la llave foranea.
        $this->call(CategorySeeder::class);

        // Despues de categorias, ahora si creamos computadoras con category_id valido.
        $this->call(ComputerSeeder::class);
    }
}