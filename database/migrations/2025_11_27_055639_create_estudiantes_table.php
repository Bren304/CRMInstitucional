<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('prospecto_id')->unique()->nullable();
            $table->string('matricula')->unique();
            $table->string('dni')->unique();
            $table->string('nombre_completo');
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->unsignedBigInteger('facultad_id')->nullable();
            $table->unsignedBigInteger('carrera_id')->nullable();
            $table->integer('semestre_actual')->nullable();
            $table->decimal('promedio_semestre');
            $table->decimal('promedio_general');
            $table->enum('estado', ['Activo', 'Inactivo', 'Graduado', 'Retirado'])->default('Activo');
            $table->boolean('graduado')->default('0');
            $table->timestamps();

            $table->foreign('prospecto_id')->references('id')->on('prospectos')->onDelete('set null');
            $table->foreign('facultad_id')->references('id')->on('facultades')->onDelete('set null');
            $table->foreign('carrera_id')->references('id')->on('carreras')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
