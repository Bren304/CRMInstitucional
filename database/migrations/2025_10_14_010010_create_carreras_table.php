<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('carreras', function (Blueprint $table) {
            $table->string('SNIES')->primary(); // Código SNIES como clave primaria
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('nivel', ['Pregrado', 'Tecnológico']);
            $table->string('modalidad');
            $table->integer('duracion'); // Semestres
            $table->integer('creditos'); 
            $table->decimal('valor_semestre', 12,2);
            $table->decimal('valor_matricula'); //Generalmente usando SMMLV como referencia
            $table->boolean('estado')->default(true);
            // Relación con facultades
            $table->foreignId('facultad_id')->constrained('facultades')->onDelete('cascade');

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
