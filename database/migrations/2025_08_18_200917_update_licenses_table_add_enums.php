<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('licenses', function (Blueprint $table) {
            // Si las columnas ya existen pero son del tipo incorrecto
            $table->string('plan_type')->change();
            $table->string('status')->default('active')->change();
        });
    }

    public function down()
    {
        Schema::table('licenses', function (Blueprint $table) {
            // Revertir cambios si es necesario
        });
    }
};