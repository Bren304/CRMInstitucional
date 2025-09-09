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
        Schema::create('usuario_carrera', function (Blueprint $table) {
            $table->id('id_usuario_carrera');
            $table->foreignId('fkusu')->constrained('users')->onDelete('cascade');
            $table->foreignId('fkcar')->references('idcar')->on('carreras')->onDelete('cascade');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_carrera');
    }
};
