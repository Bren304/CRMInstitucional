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
            Schema::create('preregistros', function (Blueprint $table) {
                $table->id();
                $table->string('dni')->unique();
                $table->string('nombre_completo');
                $table->string('email')->unique();
                $table->string('telefono');

                // Relacion con facultades
                $table->foreignId('facultad_id')->constrained('facultades')->onDelete('cascade');

                $table->date('fecha_preregistro')->useCurrent();
                $table->string('campana_marketing')->default('2026-1');
                $table->boolean('confirmado')->default(false);
                $table->string('token_confirmacion', 60)->nullable();
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preregistros');
    }
};
