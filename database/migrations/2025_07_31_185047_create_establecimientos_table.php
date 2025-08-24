<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('establecimientos', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id')->index();
            $table->string('nombre_propiedad');
            $table->string('rnt')->unique(); // Registro Nacional de Turismo
            $table->text('descripcion')->nullable();
            $table->string('ciudad');
            $table->string('direccion');
            $table->decimal('valor_aseo_mensual', 10, 2)->default(0);
            $table->integer('numero_habitaciones')->default(1);
            $table->integer('numero_banos')->default(1);
            $table->integer('capacidad_huespedes')->default(2);
            $table->json('amenidades')->nullable();
            $table->text('notas')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('establecimientos');
    }
};