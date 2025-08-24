<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->enum('duration_type', ['days', 'months', 'years'])->default('days');
            $table->integer('duration_value')->default(15);
            $table->enum('license_type', ['trial', 'basic', 'premium', 'enterprise'])->default('trial');
            $table->text('features')->nullable(); // JSON de características
        });
    }

    public function down(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->dropColumn(['duration_type', 'duration_value', 'license_type', 'features']);
        });
    }
};