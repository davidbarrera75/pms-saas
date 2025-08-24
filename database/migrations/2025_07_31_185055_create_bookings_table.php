<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('bookings'); // Eliminar la tabla existente
        
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('establecimiento_id')->constrained('establecimientos')->onDelete('cascade');
            $table->string('codigo_confirmacion')->unique();
            $table->string('nombre_huesped');
            $table->string('email_huesped')->nullable();
            $table->string('telefono_huesped')->nullable();
            $table->date('fecha_llegada');
            $table->date('fecha_salida');
            $table->integer('numero_huespedes')->default(1);
            $table->integer('numero_noches');
            $table->decimal('pago_total', 10, 2);
            $table->decimal('tarifa_airbnb', 10, 2)->nullable();
            $table->decimal('ganancia_anfitrion', 10, 2);
            $table->decimal('comision_airbnb', 10, 2)->nullable();
            $table->decimal('impuestos', 10, 2)->nullable();
            $table->decimal('tarifa_limpieza', 10, 2)->nullable();
            $table->enum('estado', ['confirmada', 'en_curso', 'completada', 'cancelada'])->default('confirmada');
            $table->enum('estado_limpieza', ['pendiente', 'en_proceso', 'completada'])->default('pendiente');
            $table->text('notas')->nullable();
            $table->json('documentos')->nullable();
            $table->timestamp('fecha_checkin')->nullable();
            $table->timestamp('fecha_checkout')->nullable();
            $table->timestamps();

            $table->index(['fecha_llegada', 'fecha_salida']);
            $table->index('codigo_confirmacion');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};