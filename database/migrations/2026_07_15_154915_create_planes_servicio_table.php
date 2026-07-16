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
        Schema::create('planes_servicio', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_plan', 100)->unique();
            $table->unsignedInteger('velocidad_mbps');
            $table->decimal('precio_mensual', 10, 2);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planes_servicio');
    }
};
