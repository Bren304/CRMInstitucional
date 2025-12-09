<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carreras', function (Blueprint $table) {
            $table->id();
            $table->string('SNIES');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('nivel', ['Pregrado', 'Tecnología']);
            $table->string('modalidad');
            $table->integer('duracion'); // Semestres
            $table->integer('creditos'); 
            $table->boolean('estado')->default(true);

            // Relación con facultades
            $table->foreignId('facultad_id')->constrained('facultades')->onDelete('cascade');

            // Programa al que pertenece
            $table->foreignId('programa_id')->constrained('programas')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carreras');
    }
};
