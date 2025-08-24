<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EstablecimientoResource\Pages;
use App\Models\Establecimiento;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EstablecimientoResource extends Resource
{
    protected static ?string $model = Establecimiento::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    
    protected static ?string $navigationLabel = 'Establecimientos';
    
    protected static ?string $modelLabel = 'Establecimiento';
    
    protected static ?string $pluralModelLabel = 'Establecimientos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información Básica')
                    ->schema([
                        Forms\Components\TextInput::make('nombre_propiedad')
                            ->label('Nombre de la Propiedad')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('numero_rnt')
                            ->label('Número RNT')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->helperText('Identificador único para conectar con N8N'),
                        
                        Forms\Components\Textarea::make('descripcion')
                            ->label('Descripción')
                            ->rows(3),
                    ])->columns(2),

                Forms\Components\Section::make('Ubicación')
                    ->schema([
                        Forms\Components\TextInput::make('direccion')
                            ->label('Dirección')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('ciudad')
                            ->label('Ciudad')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('pais')
                            ->label('País')
                            ->default('Colombia')
                            ->maxLength(255),
                    ])->columns(3),

                Forms\Components\Section::make('Detalles de la Propiedad')
                    ->schema([
                        Forms\Components\TextInput::make('capacidad_huespedes')
                            ->label('Capacidad de Huéspedes')
                            ->numeric()
                            ->default(1)
                            ->minValue(1),
                        
                        Forms\Components\TextInput::make('precio_base_noche')
                            ->label('Precio Base por Noche')
                            ->numeric()
                            ->prefix('$'),
                        
                        Forms\Components\TextInput::make('valor_aseo_mensual')
                            ->label('Valor Aseo Mensual')
                            ->numeric()
                            ->prefix('$'),
                        
                        Forms\Components\Select::make('estado')
                            ->label('Estado')
                            ->options([
                                'activo' => 'Activo',
                                'inactivo' => 'Inactivo',
                                'mantenimiento' => 'En Mantenimiento',
                            ])
                            ->default('activo')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Información Adicional')
                    ->schema([
                        Forms\Components\Textarea::make('notas')
                            ->label('Notas')
                            ->rows(4),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre_propiedad')
                    ->label('Propiedad')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('numero_rnt')
                    ->label('RNT')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('ciudad')
                    ->label('Ciudad')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('capacidad_huespedes')
                    ->label('Capacidad')
                    ->suffix(' huéspedes'),
                
                Tables\Columns\TextColumn::make('precio_base_noche')
                    ->label('Precio/Noche')
                    ->money('COP')
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('estado')
                    ->label('Estado')
                    ->colors([
                        'success' => 'activo',
                        'warning' => 'mantenimiento',
                        'danger' => 'inactivo',
                    ]),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'activo' => 'Activo',
                        'inactivo' => 'Inactivo',
                        'mantenimiento' => 'En Mantenimiento',
                    ]),
                
                Tables\Filters\SelectFilter::make('ciudad'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEstablecimientos::route('/'),
            'create' => Pages\CreateEstablecimiento::route('/create'),
            'edit' => Pages\EditEstablecimiento::route('/{record}/edit'),
        ];
    }
}