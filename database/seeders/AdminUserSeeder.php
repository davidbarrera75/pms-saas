<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador principal
        User::create([
            'name' => 'David Barrera',
            'email' => 'admin@pms-saas.com',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'tenant_id' => null, // Admin no pertenece a ningún tenant
            'is_active' => true,
            'phone' => '+57 300 123 4567',
            'notes' => 'Cuenta de administrador principal del sistema',
            'email_verified_at' => now(),
        ]);

        $this->command->info('Usuario administrador creado exitosamente');
        $this->command->info('Email: admin@pms-saas.com');
        $this->command->info('Password: Admin123!');
    }
}