<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('computers', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('id_computer');
            $table->string('barcode')->nullable()->unique()->after('computer_model');

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('computers', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropUnique(['barcode']);
            $table->dropColumn(['category_id', 'barcode']);
        });
    }
};
