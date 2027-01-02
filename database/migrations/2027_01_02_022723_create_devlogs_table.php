<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('devlogs', function (Blueprint $table) {
            $table->id();
            $table->string('version');
            $table->string('titulo');
            $table->string('descripcion');
            $table->enum('tipo', ['feature', 'fix', 'update'])->default('feature');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devlogs');
    }
};
