<?php

namespace App\Filament\Resources;

use App\Enums\LicenseStatus;
use App\Enums\PlanType;
use App\Filament\Resources\LicenseResource\Pages;
use App\Models\License;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LicenseResource extends Resource
{
    protected static ?string $model = License::class;
    protected static ?string $navigationIcon = 'heroicon-o-key';
    protected static ?string $navigationLabel = 'Licencias';
    protected static ?string $modelLabel = 'Licencia';
    protected static ?string $pluralModelLabel = 'Licencias';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información del Tenant')
                    ->schema([
                        Forms\Components\Select::make('tenant_id')
                            ->label('Tenant')
                            ->relationship('tenant', 'id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('id')
                                    ->label('ID del Tenant')
                                    ->required(),
                                Forms\Components\KeyValue::make('data')
                                    ->label('Datos adicionales'),
                            ]),
                    ]),

                Forms\Components\Section::make('Detalles del Plan')
                    ->schema([
                        Forms\Components\Select::make('plan_type')
                            ->label('Tipo de Plan')
                            ->options(PlanType::class)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $plan = PlanType::from($state);
                                    $set('max_properties', $plan->getMaxProperties());
                                    $set('price', $plan->getPrice());
                                }
                            }),

                        Forms\Components\TextInput::make('max_properties')
                            ->label('Máximo de Propiedades')
                            ->numeric()
                            ->required()
                            ->minValue(1),

                        Forms\Components\TextInput::make('price')
                            ->label('Precio')
                            ->numeric()
                            ->prefix('$')
                            ->required(),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Vigencia')
                    ->schema([
                        Forms\Components\DateTimePicker::make('starts_at')
                            ->label('Fecha de Inicio')
                            ->default(now())
                            ->required(),

                        Forms\Components\DateTimePicker::make('expires_at')
                            ->label('Fecha de Expiración')
                            ->default(now()->addMonth())
                            ->required(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('¿Está activa?')
                            ->default(true),

                        Forms\Components\Select::make('status')
                            ->label('Estado')
                            ->options(LicenseStatus::class)
                            ->default(LicenseStatus::ACTIVE)
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Información Adicional')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('Notas')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant.id')
                    ->label('Tenant')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('plan_type')
                    ->label('Plan')
                    ->badge(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Activa')
                    ->boolean(),

                Tables\Columns\TextColumn::make('max_properties')
                    ->label('Propiedades')
                    ->numeric(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Precio')
                    ->money('COP'),

                Tables\Columns\TextColumn::make('expires_at')
                    ->label('Expira')
                    ->dateTime('d/m/Y')
                    ->color(fn ($record) => $record->expires_at->isPast() ? 'danger' : 'success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creada')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(LicenseStatus::class),

                Tables\Filters\SelectFilter::make('plan_type')
                    ->label('Plan')
                    ->options(PlanType::class),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Activa'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLicenses::route('/'),
            'create' => Pages\CreateLicense::route('/create'),
            'edit' => Pages\EditLicense::route('/{record}/edit'),
        ];
    }
}