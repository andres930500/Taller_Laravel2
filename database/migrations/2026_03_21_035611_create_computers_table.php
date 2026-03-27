<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComputersTable extends Migration
{
    public function up(): void
    {
        Schema::create('computers', function (Blueprint $table) {
            $table->id('id_computer');
            $table->string('computer_brand');
            $table->string('computer_model');
            $table->double('computer_price', 10, 2);
            $table->integer('computer_ram_size');
            $table->boolean('computer_is_laptop')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computers');
    }
}