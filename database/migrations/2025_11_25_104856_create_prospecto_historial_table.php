<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospecto_historial', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospecto_id')->constrained()->onDelete('cascade');
            $table->string('tipo');  // llamada, correo, actualización, estado, nota, etc
            $table->text('descripcion')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospecto_historial');
    }
};