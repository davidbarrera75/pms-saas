<?php

namespace App\Filament\Resources\TenantResource\Pages;

use App\Filament\Resources\TenantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use App\Models\User;
use App\Models\License;

class EditTenant extends EditRecord
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // 🔗 ACCEDER COMO CLIENTE
            Actions\Action::make('login_as_tenant')
                ->label('Acceder como Cliente')
                ->icon('heroicon-o-arrow-right-on-rectangle')
                ->color('info')
                ->url(function () {
                    $record = $this->getRecord();
                    $domain = $record->domains->first()->domain ?? ($record->id . '.localhost');
                    return "https://{$domain}/app";
                })
                ->openUrlInNewTab(),

            // ⏰ EXTENDER TRIAL
            Actions\Action::make('extend_trial')
                ->label('Extender Trial')
                ->icon('heroicon-o-clock')
                ->color('success')
                ->visible(function () {
                    return $this->getRecord()->isTrial();
                })
                ->form([
                    \Filament\Forms\Components\TextInput::make('days')
                        ->label('Días a extender')
                        ->numeric()
                        ->required()
                        ->minValue(1)
                        ->maxValue(365)
                        ->default(15)
                        ->helperText('Días adicionales que se agregarán al período de prueba'),
                        
                    \Filament\Forms\Components\Textarea::make('reason')
                        ->label('Motivo de la extensión')
                        ->rows(2)
                        ->placeholder('Ej: Cliente solicita más tiempo para evaluar, demostración, etc.')
                        ->maxLength(500),
                ])
                ->action(function (array $data) {
                    $this->getRecord()->extendTrial($data['days']);
                    
                    // Log de la acción
                    \Illuminate\Support\Facades\Log::info('Trial extendido', [
                        'tenant_id' => $this->getRecord()->id,
                        'days_added' => $data['days'],
                        'reason' => $data['reason'] ?? 'Sin motivo especificado',
                        'extended_by' => auth()->id(),
                        'new_trial_end' => $this->getRecord()->getTrialEndsAt(),
                    ]);
                    
                    Notification::make()
                        ->success()
                        ->title('Trial extendido exitosamente')
                        ->body("Se agregaron {$data['days']} días al trial. Nueva fecha de expiración: " . 
                               $this->getRecord()->getTrialEndsAt()->format('d/m/Y H:i'))
                        ->duration(8000)
                        ->send();
                }),

            // ⏸️ SUSPENDER TENANT
            Actions\Action::make('suspend')
                ->label('Suspender')
                ->icon('heroicon-o-pause-circle')
                ->color('danger')
                ->visible(function () {
                    $record = $this->getRecord();
                    return $record->isActive() || $record->isTrial();
                })
                ->requiresConfirmation()
                ->modalHeading('Suspender Tenant')
                ->modalDescription('¿Estás seguro de que quieres suspender este tenant? El cliente no podrá acceder hasta que sea reactivado.')
                ->modalSubmitActionLabel('Sí, suspender')
                ->form([
                    \Filament\Forms\Components\Textarea::make('reason')
                        ->label('Motivo de suspensión')
                        ->required()
                        ->maxLength(500)
                        ->rows(3)
                        ->placeholder('Ej: Falta de pago, violación de términos de servicio, etc.'),
                        
                    \Filament\Forms\Components\Toggle::make('notify_user')
                        ->label('Notificar al usuario por email')
                        ->default(true)
                        ->helperText('Se enviará un email explicando la suspensión'),
                ])
                ->action(function (array $data) {
                    $this->getRecord()->suspend($data['reason']);
                    
                    // Log de la acción
                    \Illuminate\Support\Facades\Log::warning('Tenant suspendido', [
                        'tenant_id' => $this->getRecord()->id,
                        'reason' => $data['reason'],
                        'suspended_by' => auth()->id(),
                        'notify_user' => $data['notify_user'] ?? false,
                    ]);
                    
                    // TODO: Enviar email si notify_user es true
                    if ($data['notify_user'] ?? false) {
                        // Implementar envío de email
                    }
                    
                    Notification::make()
                        ->warning()
                        ->title('Tenant suspendido')
                        ->body('El tenant ha sido suspendido exitosamente. El cliente no podrá acceder.')
                        ->duration(8000)
                        ->send();

                    // Refrescar para actualizar la vista
                    $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->getRecord()]));
                }),

            // ✅ ACTIVAR TENANT
            Actions\Action::make('activate')
                ->label('Activar')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(function () {
                    $record = $this->getRecord();
                    return !$record->isActive() && !$record->isTrial();
                })
                ->requiresConfirmation()
                ->modalHeading('Activar Tenant')
                ->modalDescription('¿Estás seguro de que quieres activar este tenant?')
                ->modalSubmitActionLabel('Sí, activar')
                ->form([
                    \Filament\Forms\Components\Textarea::make('reason')
                        ->label('Motivo de activación')
                        ->rows(2)
                        ->placeholder('Ej: Pago recibido, problema resuelto, etc.')
                        ->maxLength(500),
                        
                    \Filament\Forms\Components\Toggle::make('notify_user')
                        ->label('Notificar al usuario por email')
                        ->default(true)
                        ->helperText('Se enviará un email confirmando la reactivación'),
                ])
                ->action(function (array $data) {
                    $this->getRecord()->activate();
                    
                    // Log de la acción
                    \Illuminate\Support\Facades\Log::info('Tenant activado', [
                        'tenant_id' => $this->getRecord()->id,
                        'reason' => $data['reason'] ?? 'Sin motivo especificado',
                        'activated_by' => auth()->id(),
                        'notify_user' => $data['notify_user'] ?? false,
                    ]);
                    
                    // TODO: Enviar email si notify_user es true
                    if ($data['notify_user'] ?? false) {
                        // Implementar envío de email
                    }
                    
                    Notification::make()
                        ->success()
                        ->title('Tenant activado')
                        ->body('El tenant ha sido activado exitosamente. El cliente ya puede acceder.')
                        ->duration(8000)
                        ->send();

                    // Refrescar para actualizar la vista
                    $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->getRecord()]));
                }),

            // 🔑 GESTIONAR LICENCIA
            Actions\Action::make('manage_license')
                ->label('Gestionar Licencia')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->visible(function () {
                    return $this->getRecord()->activeLicense !== null;
                })
                ->form([
                    \Filament\Forms\Components\Select::make('action')
                        ->label('Acción')
                        ->options([
                            'extend' => 'Extender Licencia Actual',
                            'upgrade' => 'Cambiar Tipo de Licencia',
                            'suspend_license' => 'Suspender Licencia',
                        ])
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, \Filament\Forms\Set $set) {
                            // Configurar valores por defecto según la acción
                            if ($state === 'extend') {
                                $set('duration_type', 'months');
                                $set('duration_value', 1);
                            }
                        }),

                    \Filament\Forms\Components\Grid::make(2)
                        ->schema([
                            \Filament\Forms\Components\Select::make('duration_type')
                                ->label('Tipo de Duración')
                                ->options([
                                    'days' => 'Días',
                                    'months' => 'Meses',
                                    'years' => 'Años',
                                ])
                                ->required()
                                ->visible(fn (\Filament\Forms\Get $get) => in_array($get('action'), ['extend', 'upgrade'])),

                            \Filament\Forms\Components\TextInput::make('duration_value')
                                ->label('Duración')
                                ->numeric()
                                ->minValue(1)
                                ->maxValue(999)
                                ->required()
                                ->visible(fn (\Filament\Forms\Get $get) => in_array($get('action'), ['extend', 'upgrade'])),
                        ]),

                    \Filament\Forms\Components\Select::make('new_license_type')
                        ->label('Nuevo Tipo de Licencia')
                        ->options([
                            'trial' => 'Trial (2 propiedades)',
                            'basic' => 'Básica (5 propiedades)',
                            'premium' => 'Premium (20 propiedades)',
                            'enterprise' => 'Enterprise (Ilimitadas)',
                        ])
                        ->required()
                        ->visible(fn (\Filament\Forms\Get $get) => $get('action') === 'upgrade'),

                    \Filament\Forms\Components\Textarea::make('reason')
                        ->label('Motivo/Notas')
                        ->required()
                        ->rows(3)
                        ->placeholder('Explica el motivo de este cambio')
                        ->maxLength(500),
                ])
                ->action(function (array $data) {
                    $license = $this->getRecord()->activeLicense;
                    
                    switch ($data['action']) {
                        case 'extend':
                            $license->renew($data['duration_value']);
                            
                            \Illuminate\Support\Facades\Log::info('Licencia extendida', [
                                'tenant_id' => $this->getRecord()->id,
                                'license_id' => $license->id,
                                'duration' => $data['duration_value'],
                                'reason' => $data['reason'],
                                'extended_by' => auth()->id(),
                            ]);
                            
                            Notification::make()
                                ->success()
                                ->title('Licencia extendida exitosamente')
                                ->body("Nueva fecha de expiración: " . $license->fresh()->expires_at->format('d/m/Y'))
                                ->send();
                            break;

                        case 'upgrade':
                            // Crear nueva licencia
                            $newLicense = License::createWithDuration(
                                $license->tenant_id,
                                $data['new_license_type'],
                                $data['duration_type'],
                                $data['duration_value']
                            );
                            
                            // Cancelar la anterior
                            $license->update([
                                'status' => 'cancelled',
                                'notes' => ($license->notes ?? '') . "\n\nCancelada por upgrade: " . $data['reason']
                            ]);
                            
                            \Illuminate\Support\Facades\Log::info('Licencia actualizada', [
                                'tenant_id' => $this->getRecord()->id,
                                'old_license_id' => $license->id,
                                'new_license_id' => $newLicense->id,
                                'new_type' => $data['new_license_type'],
                                'reason' => $data['reason'],
                                'upgraded_by' => auth()->id(),
                            ]);
                            
                            Notification::make()
                                ->success()
                                ->title('Plan actualizado exitosamente')
                                ->body("Nuevo plan: " . ucfirst($data['new_license_type']))
                                ->send();
                            break;

                        case 'suspend_license':
                            $license->update([
                                'status' => 'suspended',
                                'notes' => ($license->notes ?? '') . "\n\nSuspendida: " . $data['reason']
                            ]);
                            
                            \Illuminate\Support\Facades\Log::warning('Licencia suspendida', [
                                'tenant_id' => $this->getRecord()->id,
                                'license_id' => $license->id,
                                'reason' => $data['reason'],
                                'suspended_by' => auth()->id(),
                            ]);
                            
                            Notification::make()
                                ->warning()
                                ->title('Licencia suspendida')
                                ->body('La licencia ha sido suspendida.')
                                ->send();
                            break;
                    }

                    // Refrescar para mostrar cambios
                    $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->getRecord()]));
                }),

            // 🔐 RESETEAR CONTRASEÑA ADMIN
            Actions\Action::make('reset_admin_password')
                ->label('Resetear Contraseña Admin')
                ->icon('heroicon-o-lock-closed')
                ->color('warning')
                ->form([
                    \Filament\Forms\Components\TextInput::make('new_password')
                        ->label('Nueva Contraseña')
                        ->password()
                        ->required()
                        ->minLength(8)
                        ->helperText('Mínimo 8 caracteres'),
                        
                    \Filament\Forms\Components\TextInput::make('confirm_password')
                        ->label('Confirmar Contraseña')
                        ->password()
                        ->required()
                        ->same('new_password'),
                        
                    \Filament\Forms\Components\Toggle::make('send_notification')
                        ->label('Enviar notificación por email')
                        ->default(true)
                        ->helperText('Se enviará un email al administrador con la nueva contraseña'),

                    \Filament\Forms\Components\Toggle::make('force_password_change')
                        ->label('Forzar cambio de contraseña en próximo login')
                        ->default(false)
                        ->helperText('El usuario deberá cambiar su contraseña al iniciar sesión'),
                ])
                ->action(function (array $data) {
                    $tenant = $this->getRecord();
                    
                    $tenant->run(function () use ($data, $tenant) {
                        $admin = User::where('role', 'anfitrion')->first();
                        if ($admin) {
                            $admin->update([
                                'password' => Hash::make($data['new_password']),
                                'must_change_password' => $data['force_password_change'] ?? false,
                            ]);

                            \Illuminate\Support\Facades\Log::info('Contraseña admin reseteada', [
                                'tenant_id' => $tenant->id,
                                'admin_user_id' => $admin->id,
                                'admin_email' => $admin->email,
                                'reset_by' => auth()->id(),
                                'force_change' => $data['force_password_change'] ?? false,
                            ]);

                            // TODO: Enviar email si send_notification es true
                            if ($data['send_notification'] ?? false) {
                                // Implementar envío de email con nueva contraseña
                            }

                            Notification::make()
                                ->success()
                                ->title('Contraseña reseteada exitosamente')
                                ->body("La contraseña del administrador ({$admin->email}) ha sido actualizada.")
                                ->duration(8000)
                                ->send();
                        } else {
                            Notification::make()
                                ->danger()
                                ->title('No se encontró el usuario administrador')
                                ->body('No hay ningún usuario con rol de anfitrión en este tenant.')
                                ->send();
                        }
                    });
                }),

            // 📊 VER ESTADÍSTICAS
            Actions\Action::make('view_stats')
                ->label('Ver Estadísticas')
                ->icon('heroicon-o-chart-bar')
                ->color('info')
                ->action(function () {
                    $tenant = $this->getRecord();
                    
                    // Obtener estadísticas del tenant
                    $stats = [
                        'Usuarios' => $tenant->users()->count(),
                        'Dominios' => $tenant->domains()->count(),
                        'Licencias' => $tenant->licenses()->count(),
                        'Estado' => $tenant->getStatus(),
                        'Días restantes' => $tenant->getDaysRemaining() ?? 'Sin límite',
                        'Puede crear propiedades' => $tenant->canCreateProperty() ? 'Sí' : 'No',
                        'Límite propiedades' => $tenant->getMaxProperties() === 999 ? 'Ilimitadas' : $tenant->getMaxProperties(),
                    ];
                    
                    $statsText = collect($stats)->map(fn($value, $key) => "**{$key}:** {$value}")->implode("\n");
                    
                    Notification::make()
                        ->info()
                        ->title("Estadísticas de {$tenant->getBusinessName()}")
                        ->body($statsText)
                        ->duration(15000)
                        ->send();
                }),

            // 🗑️ ELIMINAR
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Eliminar Anfitrión')
                ->modalDescription('⚠️ ATENCIÓN: Esta acción eliminará permanentemente el tenant y TODOS sus datos asociados (usuarios, reservas, configuraciones, licencias, etc.). Esta acción NO se puede deshacer.')
                ->modalSubmitActionLabel('Sí, eliminar permanentemente')
                ->successRedirectUrl(TenantResource::getUrl()),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord();
        
        // Mapear los campos reales a la estructura que espera el formulario
        $data['data'] = [
            'business_name' => $record->company_name ?? $record->data['business_name'] ?? $record->data['company_name'] ?? '',
            'contact_email' => $record->contact_email ?? $record->data['contact_email'] ?? '',
            'contact_phone' => $record->contact_phone ?? $record->data['contact_phone'] ?? '',
            'notes' => $record->notes ?? $record->data['notes'] ?? '',
        ];
        
        // También mapear campos de licencia si están en data
        if (isset($record->data['license_type'])) {
            $data['license_type'] = $record->data['license_type'];
        }
        if (isset($record->data['duration_type'])) {
            $data['duration_type'] = $record->data['duration_type'];
        }
        if (isset($record->data['duration_value'])) {
            $data['duration_value'] = $record->data['duration_value'];
        }
        if (isset($record->data['max_properties'])) {
            $data['max_properties'] = $record->data['max_properties'];
        }
        
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $businessData = $data['data'] ?? [];
        
        $updateData = [
            'company_name' => $businessData['business_name'] ?? $record->company_name,
            'contact_email' => $businessData['contact_email'] ?? $record->contact_email,
            'contact_phone' => $businessData['contact_phone'] ?? $record->contact_phone,
            'notes' => $businessData['notes'] ?? $record->notes,
            'max_properties' => $data['max_properties'] ?? $record->max_properties,
            'data' => array_merge($record->data ?? [], [
                'business_name' => $businessData['business_name'] ?? $record->company_name,
                'company_name' => $businessData['business_name'] ?? $record->company_name,
                'contact_email' => $businessData['contact_email'] ?? $record->contact_email,
                'contact_phone' => $businessData['contact_phone'] ?? $record->contact_phone,
                'notes' => $businessData['notes'] ?? $record->notes,
                'max_properties' => $data['max_properties'] ?? $record->max_properties,
                'updated_by' => auth()->id(),
                'updated_at' => now()->toISOString(),
            ])
        ];

        $record->update($updateData);
        return $record;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Anfitrión actualizado exitosamente';
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Anfitrión actualizado exitosamente')
            ->body("Los datos de '{$this->getRecord()->getBusinessName()}' han sido actualizados.")
            ->duration(5000);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}