<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animales', function (Blueprint $table) {
            $table->id();
            $table->string('numero_arete')->unique();
            $table->string('nombre')->nullable();
            $table->unsignedBigInteger('raza_id')->nullable();
            $table->unsignedBigInteger('rancho_id')->nullable()->index();
            $table->float('peso_inicial_kg')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('ruta_pdf_registro')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animales');
    }
};
