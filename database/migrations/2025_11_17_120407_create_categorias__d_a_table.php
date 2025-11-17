<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias_DA', function (Blueprint $table) {
            $table->id();                                  // id
            $table->string('nombre', 100)->unique();       // nombre (único)
            $table->text('descripcion')->nullable();       // descripción
            $table->boolean('activo')->default(true);      // activo (boolean)
            $table->unsignedTinyInteger('prioridad')->default(1); // prioridad
            $table->timestamps();                          // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias_DA');
    }
};
