<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devolucions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas');
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('user_id')->constrained('users');
            $table->integer('cantidad');
            $table->enum('motivo', ['defecto', 'error_venta', 'insatisfaccion']);
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada'])->default('aprobada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devolucions');
    }
};
