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
        Schema::create('equipos_inventario', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_mac', 17)->unique();
            $table->string('marca', 100);
            $table->string('modelo', 100);
            $table->enum('estado', ['asignado', 'disponible'])->default('disponible');
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos_inventario');
    }
};
