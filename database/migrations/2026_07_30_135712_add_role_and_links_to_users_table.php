<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->enum('role', ['admin', 'tecnico', 'cliente'])->default('cliente')->after('email');
            $table->foreignId('cliente_id')->nullable()->after('role')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('empleado_id')->nullable()->after('cliente_id')->constrained('empleados')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['cliente_id']);
            $table->dropForeign(['empleado_id']);
            $table->dropColumn(['role', 'cliente_id', 'empleado_id']);
        });
    }
};
