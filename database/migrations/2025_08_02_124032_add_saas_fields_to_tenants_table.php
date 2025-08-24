<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('business_name');
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->enum('status', ['trial', 'active', 'suspended', 'expired'])->default('trial');
            $table->timestamp('trial_ends_at')->nullable();
            $table->integer('max_properties')->default(5);
            $table->text('notes')->nullable();
            
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn([
                'business_name', 'contact_email', 'contact_phone', 
                'status', 'trial_ends_at', 'max_properties', 'notes'
            ]);
        });
    }
};