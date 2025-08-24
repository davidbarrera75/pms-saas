<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TenantResource\Pages;
use App\Models\Tenant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationLabel = 'Anfitriones';
    protected static ?string $modelLabel = 'Anfitrión';
    protected static ?string $pluralModelLabel = 'Anfitriones';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    // PASO 1: Información del Tenant/Empresa
                    Forms\Components\Wizard\Step::make('Información de la Empresa')
                        ->description('Datos principales del anfitrión')
                        ->schema([
                            Forms\Components\TextInput::make('id')
                                ->label('ID del Anfitrión')
                                ->required()
                                ->unique(table: 'tenants', column: 'id', ignoreRecord: true)
                                ->placeholder('empresa_001')
                                ->helperText('Identificador único, sin espacios'),

                            Forms\Components\TextInput::make('company_name')
                                ->label('Nombre de la Empresa')
                                ->required()
                                ->placeholder('Mi Empresa S.A.S'),

                            Forms\Components\TextInput::make('contact_email')
                                ->label('Email de Contacto de la Empresa')
                                ->email()
                                ->required()
                                ->placeholder('info@empresa.com'),

                            Forms\Components\TextInput::make('contact_phone')
                                ->label('Teléfono de la Empresa')
                                ->tel()
                                ->placeholder('+57 300 123 4567'),

                            Forms\Components\TextInput::make('domain')
                                ->label('Dominio')
                                ->placeholder('empresa001.localhost')
                                ->helperText('Dejar vacío para usar ID + .localhost')
                                ->nullable(),
                        ]),

                    // PASO 2: Usuario Administrador
                    Forms\Components\Wizard\Step::make('Usuario Administrador')
                        ->description('Credenciales del administrador principal')
                        ->schema([
                            Forms\Components\TextInput::make('user_name')
                                ->label('Nombre del Administrador')
                                ->required()
                                ->placeholder('Juan Pérez'),

                            Forms\Components\TextInput::make('user_email')
                                ->label('Email del Administrador')
                                ->email()
                                ->required()
                                ->unique(table: 'users', column: 'email')
                                ->placeholder('admin@empresa.com'),

                            Forms\Components\TextInput::make('user_password')
                                ->label('Contraseña')
                                ->password()
                                ->required()
                                ->minLength(8)
                                ->confirmed()
                                ->placeholder('Mínimo 8 caracteres'),

                            Forms\Components\TextInput::make('user_password_confirmation')
                                ->label('Confirmar Contraseña')
                                ->password()
                                ->required()
                                ->placeholder('Repetir contraseña'),

                            Forms\Components\TextInput::make('user_phone')
                                ->label('Teléfono del Administrador')
                                ->tel()
                                ->nullable()
                                ->placeholder('+57 300 123 4567'),

                            Forms\Components\Toggle::make('send_welcome_email')
                                ->label('Enviar email de bienvenida')
                                ->default(false)
                                ->helperText('Enviar credenciales por email al administrador'),
                        ]),

                    // PASO 3: Licencia y Plan
                    Forms\Components\Wizard\Step::make('Licencia y Plan')
                        ->description('Configuración del plan y límites')
                        ->schema([
                            Forms\Components\Select::make('license_type')
                                ->label('Tipo de Licencia')
                                ->options([
                                    'trial' => 'Prueba (15 días gratis)',
                                    'basic' => 'Básico (10 propiedades)',
                                    'premium' => 'Premium (50 propiedades)',
                                    'enterprise' => 'Enterprise (Ilimitado)',
                                ])
                                ->default('trial')
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, Forms\Set $set) {
                                    $maxProperties = match($state) {
                                        'trial' => 2,
                                        'basic' => 10,
                                        'premium' => 50,
                                        'enterprise' => 999,
                                        default => 2
                                    };
                                    $set('max_properties', $maxProperties);
                                }),

                            Forms\Components\TextInput::make('max_properties')
                                ->label('Máximo de Propiedades')
                                ->numeric()
                                ->default(2)
                                ->disabled()
                                ->dehydrated(),

                            Forms\Components\Select::make('duration_type')
                                ->label('Duración')
                                ->options([
                                    'days' => 'Días',
                                    'months' => 'Meses',
                                    'years' => 'Años',
                                ])
                                ->default('days')
                                ->required(),

                            Forms\Components\TextInput::make('duration_value')
                                ->label('Valor de Duración')
                                ->numeric()
                                ->default(15)
                                ->minValue(1)
                                ->required()
                                ->helperText('Número de días/meses/años según la selección anterior'),

                            Forms\Components\Select::make('status')
                                ->label('Estado Inicial')
                                ->options([
                                    'active' => 'Activo',
                                    'inactive' => 'Inactivo',
                                ])
                                ->default('active')
                                ->required(),

                            Forms\Components\Textarea::make('notes')
                                ->label('Notas')
                                ->rows(3)
                                ->placeholder('Información adicional...'),
                        ]),
                ])
                ->columnSpan('full')
                ->skippable()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('company_name')
                    ->label('Empresa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('contact_email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-envelope'),

                Tables\Columns\TextColumn::make('contact_phone')
                    ->label('Teléfono')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Estado')
                    ->colors([
                        'success' => 'active',
                        'danger' => 'inactive',
                        'warning' => 'suspended',
                    ]),

                Tables\Columns\TextColumn::make('max_properties')
                    ->label('Prop. Máx.')
                    ->numeric()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('licenses_count')
                    ->label('Licencias')
                    ->counts('licenses')
                    ->badge(),

                Tables\Columns\TextColumn::make('activeLicense.license_type')
                    ->label('Plan')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match($state) {
                        'trial' => '🆓 Prueba',
                        'basic' => '⭐ Básico',
                        'premium' => '💎 Premium',
                        'enterprise' => '🚀 Enterprise',
                        default => '❌ Sin Plan'
                    }),

                Tables\Columns\TextColumn::make('activeLicense.expires_at')
                    ->label('Expira')
                    ->date('d/m/Y')
                    ->color(fn ($state) => $state && $state->isFuture() ? 'success' : 'danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'active' => 'Activo',
                        'inactive' => 'Inactivo',
                        'suspended' => 'Suspendido',
                    ]),

                Tables\Filters\Filter::make('has_active_license')
                    ->label('Con licencia activa')
                    ->query(fn (Builder $query): Builder => $query->whereHas('activeLicense')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                Tables\Actions\Action::make('manage_license')
                    ->label('Licencias')
                    ->icon('heroicon-o-key')
                    ->color('success')
                    ->url(fn (Tenant $record): string => 
                        route('filament.admin.resources.licenses.index') . '?tableFilters[tenant_id][value]=' . $record->id
                    ),

                Tables\Actions\Action::make('login_as_tenant')
                    ->label('Acceder')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->color('warning')
                    ->url(fn (Tenant $record): string => 
                        'http://' . ($record->domains()->first()?->domain ?? $record->id . '.localhost')
                    )
                    ->openUrlInNewTab()
                    ->visible(fn (Tenant $record): bool => 
                        $record->domains()->exists()
                    ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTenants::route('/'),
            'create' => Pages\CreateTenant::route('/create'),
            'edit' => Pages\EditTenant::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'active')->count();
    }
}