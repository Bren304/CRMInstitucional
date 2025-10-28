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
                $table->string('nombre_completo');
                $table->string('email')->unique();
                $table->string('telefono')->nullable();
                $table->string('programa_interes')->nullable();
                $table->foreign('programa_interes')
                    ->references('SNIES')
                    ->on('carreras')
                    ->onDelete('set null');
                $table->date('fecha_preregistro')->useCurrent();
                $table->string('campana_marketing')->default('2026-1');
                $table->timestamps();
                $table->boolean('confirmado')->default(false);
                $table->string('token_confirmacion', 60)->nullable();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preregistro');
    }
};
