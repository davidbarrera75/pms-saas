<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('domains')) {
            Schema::create('domains', function (Blueprint $table) {
                $table->id();
                $table->string('domain', 255)->unique();
                $table->string('tenant_id');
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onUpdate('cascade')->onDelete('cascade');
                $table->index('tenant_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('domains');
    }
};