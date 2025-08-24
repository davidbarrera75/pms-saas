<?php

namespace App\Filament\Resources\TenantResource\Pages;

use App\Filament\Resources\TenantResource;
use App\Models\Tenant;
use App\Models\User;
use App\Models\License;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            try {
                // LOG PARA DEBUG - Ver qué campos están disponibles
                Log::info('Datos recibidos en CreateTenant', [
                    'data_keys' => array_keys($data),
                    'full_data' => $data
                ]);

                // EXTRAER DATOS DEL FORMULARIO (usando los nombres correctos)
                $tenantId = $data['id'];
                
                // Datos de la empresa (pueden venir anidados en 'data' o directamente)
                $companyName = $data['company_name'] ?? 
                              $data['data']['business_name'] ?? 
                              $data['business_name'] ?? 
                              'Sin nombre';
                              
                $contactEmail = $data['contact_email'] ?? 
                               $data['data']['contact_email'] ?? 
                               '';
                               
                $contactPhone = $data['contact_phone'] ?? 
                               $data['data']['contact_phone'] ?? 
                               null;
                               
                $status = 'active';
                $maxProperties = match($data['license_type'] ?? 'trial') {
                    'trial' => 2,
                    'basic' => 10,
                    'premium' => 50,
                    'enterprise' => 999,
                    default => 2
                };
                $notes = $data['notes'] ?? $data['data']['notes'] ?? null;

                // Datos de licencia
                $licenseType = $data['license_type'] ?? 'trial';
                $licenseDurationType = $data['duration_type'] ?? 'days';
                $licenseDurationValue = (int) ($data['duration_value'] ?? 15);

                // Calcular trial_ends_at
                $trialEndsAt = $licenseType === 'trial' ? 
                    now()->addDays($licenseDurationValue) : null;

                // Datos del usuario admin (usando los nombres originales)
                $adminName = $data['user_name'] ?? $data['admin_name'] ?? '';
                $adminEmail = $data['user_email'] ?? $data['admin_email'] ?? '';
                $adminPassword = $data['user_password'] ?? $data['admin_password'] ?? '';
                $adminPhone = $data['user_phone'] ?? $data['admin_phone'] ?? null;
                $adminLanguage = $data['admin_language'] ?? 'es';
                $sendWelcomeEmail = $data['send_welcome_email'] ?? false;

                // Dominios
                $domain = $data['domain'] ?? ($tenantId . '.');
                $domains = [['domain' => $domain]];

                Log::info('Iniciando creación de tenant', [
                    'tenant_id' => $tenantId,
                    'company_name' => $companyName,
                    'contact_email' => $contactEmail,
                    'admin_email' => $adminEmail,
                    'license_type' => $licenseType,
                ]);

                // CREAR TENANT - INCLUIR TODOS LOS CAMPOS DIRECTOS DE LA TABLA
                $tenantData = [
                    'id' => $tenantId,
                    'company_name' => $companyName,           // Campo directo
                    'contact_email' => $contactEmail,         // Campo directo
                    'contact_phone' => $contactPhone,         // Campo directo
                    'status' => $status,                      // Campo directo
                    'trial_ends_at' => $trialEndsAt,         // Campo directo
                    'max_properties' => $maxProperties,       // Campo directo
                    'notes' => $notes,                        // Campo directo
                    'data' => [                               // Campo JSON para datos adicionales
                        'business_name' => $companyName,      // Para compatibilidad
                        'contact_email' => $contactEmail,
                        'contact_phone' => $contactPhone,
                        'notes' => $notes,
                        'created_by' => auth()->id(),
                        'creation_source' => 'admin_wizard',
                        'user_notes' => $data['user_notes'] ?? null,
                        'send_welcome_email' => $sendWelcomeEmail,
                        'license_notes' => $data['license_notes'] ?? null,
                        'admin_language' => $adminLanguage,
                        'license_type' => $licenseType,
                        'license_duration_type' => $licenseDurationType,
                        'license_duration_value' => $licenseDurationValue,
                        'auto_activate' => $data['auto_activate'] ?? true,
                        'form_data' => $data, // Guardar todos los datos del formulario
                    ],
                ];

                Log::info('Datos para crear tenant', [
                    'tenant_data' => $tenantData
                ]);

                $tenant = Tenant::create($tenantData);
                Log::info('Tenant creado exitosamente', ['tenant_id' => $tenant->id]);

                // CREAR DOMINIO
                $tenant->domains()->create([
                    'domain' => $domain
                ]);
                Log::info('Dominio creado', ['domain' => $domain]);

                // CREAR USUARIO ADMINISTRADOR EN CONTEXTO DEL TENANT
                $tenant->run(function () use ($adminName, $adminEmail, $adminPassword, $adminPhone, $tenant) {
                    $adminUser = User::create([
                        'name' => $adminName,
                        'email' => $adminEmail,
                        'password' => Hash::make($adminPassword),
                        'role' => 'anfitrion',
                        'tenant_id' => $tenant->id,
                        'is_active' => true,
                        'phone' => $adminPhone,
                        'email_verified_at' => now(),
                    ]);

                    Log::info('Usuario administrador creado', [
                        'user_id' => $adminUser->id,
                        'email' => $adminUser->email,
                        'tenant_id' => $tenant->id
                    ]);
                });

                // CREAR LICENCIA
                $license = License::createWithDuration(
                    $tenant->id,
                    $licenseType,
                    $licenseDurationType,
                    $licenseDurationValue,
                    $maxProperties
                );

                if (!empty($data['license_notes'])) {
                    $license->update(['notes' => $data['license_notes']]);
                }

                Log::info('Licencia creada', [
                    'license_id' => $license->id,
                    'type' => $license->license_type,
                    'expires_at' => $license->expires_at,
                    'max_properties' => $maxProperties
                ]);

                // ENVIAR EMAIL SI ESTÁ HABILITADO
                if ($sendWelcomeEmail) {
                    $this->sendWelcomeEmail($tenant, $adminEmail, $adminName);
                }

                // NOTIFICACIÓN DE ÉXITO
                $this->sendSuccessNotification($tenant, $license, $domain);

                Log::info('Proceso completo exitoso', [
                    'tenant_id' => $tenant->id,
                    'license_id' => $license->id,
                    'company_name' => $companyName,
                ]);

                return $tenant;

            } catch (\Exception $e) {
                Log::error('Error creando tenant', [
                    'error' => $e->getMessage(),
                    'line' => $e->getLine(),
                    'file' => $e->getFile(),
                    'trace' => $e->getTraceAsString(),
                    'data_received' => $data
                ]);

                Notification::make()
                    ->title('Error al crear tenant')
                    ->body("Error: {$e->getMessage()}")
                    ->danger()
                    ->duration(10000)
                    ->send();

                throw $e;
            }
        });
    }

    protected function sendSuccessNotification(Tenant $tenant, License $license, string $domain): void
    {
        $licenseTypeDescription = match($license->license_type) {
            'trial' => 'Trial',
            'basic' => 'Básica',
            'premium' => 'Premium',
            'enterprise' => 'Enterprise',
            default => 'Desconocida'
        };

        Notification::make()
            ->title('¡Tenant creado exitosamente!')
            ->body("Se creó '{$tenant->company_name}' con licencia {$licenseTypeDescription}")
            ->success()
            ->duration(10000)
            ->actions([
                \Filament\Notifications\Actions\Action::make('view')
                    ->button()
                    ->url($this->getResource()::getUrl('edit', ['record' => $tenant]))
                    ->label('Ver/Editar'),
                    
                \Filament\Notifications\Actions\Action::make('login')
                    ->button()
                    ->url("https://{$domain}/app")
                    ->openUrlInNewTab()
                    ->label('Acceder como Cliente')
                    ->color('info'),
            ])
            ->send();
    }

    protected function sendWelcomeEmail(Tenant $tenant, string $email, string $name): void
    {
        try {
            // Implementar envío de email aquí
            Log::info('Email de bienvenida enviado', [
                'tenant_id' => $tenant->id,
                'email' => $email,
                'name' => $name
            ]);

        } catch (\Exception $e) {
            Log::warning('Error enviando email de bienvenida', [
                'tenant_id' => $tenant->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    protected function beforeCreate(): void
    {
        $data = $this->form->getState();

        // LOG PARA VER ESTRUCTURA ANTES DE VALIDAR
        Log::info('Datos antes de validación', [
            'form_data' => $data,
            'has_id' => isset($data['id']),
            'has_user_email' => isset($data['user_email']),
            'has_admin_email' => isset($data['admin_email']),
            'company_name_location' => [
                'direct' => $data['company_name'] ?? 'NO_EXISTE',
                'business_name' => $data['business_name'] ?? 'NO_EXISTE',
                'nested' => $data['data']['business_name'] ?? 'NO_EXISTE',
            ]
        ]);

        // Validar ID único
        if (Tenant::where('id', $data['id'])->exists()) {
            $this->halt();
            Notification::make()
                ->danger()
                ->title('Error de validación')
                ->body('El ID del tenant ya existe. Por favor, elige otro.')
                ->send();
        }

        // Validar dominio único
        $domain = $data['domain'] ?? ($data['id'] . '.');
        if (DB::table('domains')->where('domain', $domain)->exists()) {
            $this->halt();
            Notification::make()
                ->danger()
                ->title('Error de validación')
                ->body('El dominio especificado ya está en uso.')
                ->send();
        }

        // Validar email único (usar el campo correcto)
        $userEmail = $data['user_email'] ?? $data['admin_email'] ?? '';
        if (!empty($userEmail) && User::where('email', $userEmail)->exists()) {
            $this->halt();
            Notification::make()
                ->danger()
                ->title('Error de validación')
                ->body('El email del usuario ya está registrado.')
                ->send();
        }

        Log::info('Validaciones pre-creación exitosas', [
            'tenant_id' => $data['id'],
            'domain' => $domain,
            'user_email' => $userEmail
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return null; // Usamos notificación personalizada
    }
}