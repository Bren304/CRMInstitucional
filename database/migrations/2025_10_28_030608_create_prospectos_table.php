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
        Schema::create('prospectos', function (Blueprint $table) {
            $table->id();
            $table->string('dni')->unique();
            $table->string('nombre_completo');
            $table->string('email')->unique();
            $table->string('telefono');

            // Relacion con facultades
            $table->foreignId('facultad_id')
                ->nullable()
                ->constrained('facultades')
                ->nullOnDelete();
            
            $table->string('campana_marketing')->nullable();
            $table->enum('estado_seguimiento', ['Nuevo', 'Contactado', 'Interesado', 'Después', 'Confirmado', 'Perdido', 'Cancelado'])->default('Nuevo');
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prospectos');
    }
};
