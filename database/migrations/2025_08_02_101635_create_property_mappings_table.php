<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('tenant_id'); // ID del tenant
            $table->bigInteger('establecimiento_id'); // ID dentro del tenant
            $table->string('airbnb_listing_title'); // "Apartamento amoblado plenitud"
            $table->string('internal_name')->nullable(); // Nombre interno para referencia
            $table->string('platform')->default('airbnb'); // airbnb, booking, etc.
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable(); // Notas adicionales
            $table->timestamps();
            
            $table->index(['airbnb_listing_title', 'active']);
            $table->index(['tenant_id', 'establecimiento_id']);
            $table->unique(['tenant_id', 'establecimiento_id', 'platform']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_mappings');
    }
};