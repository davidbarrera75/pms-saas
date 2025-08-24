<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id')->index();
            $table->foreignId('establecimiento_id')->constrained();
            $table->string('codigo_confirmacion')->unique();
            $table->string('nombre_huesped');
            $table->string('email_huesped')->nullable();
            $table->string('telefono_huesped')->nullable();
            $table->date('fecha_entrada');
            $table->date('fecha_salida');
            $table->integer('numero_huespedes')->default(1);
            $table->decimal('valor_total', 10, 2);
            $table->decimal('comision_airbnb', 10, 2)->default(0);
            $table->decimal('ganancia_neta', 10, 2);
            $table->enum('estado', ['confirmada', 'en_curso', 'completada', 'cancelada'])->default('confirmada');
            $table->text('notas')->nullable();
            $table->json('data_original')->nullable(); // Datos crudos de n8n
            $table->timestamps();
            
            $table->index(['fecha_entrada', 'fecha_salida']);
            $table->index('estado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservas');
    }
};