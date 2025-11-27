<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrera_prospecto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospecto_id')->constrained()->onDelete('cascade');
            $table->foreignId('carrera_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrera_prospectos');
    }
};
