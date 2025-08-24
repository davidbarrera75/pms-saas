<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use App\Models\Establecimiento;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    
    protected static ?string $navigationLabel = 'Reservas';
    
    protected static ?string $modelLabel = 'Reserva';
    
    protected static ?string $pluralModelLabel = 'Reservas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la Reserva')
                    ->schema([
                        Forms\Components\Select::make('establecimiento_id')
                          ->label('Establecimiento')
                          ->options(Establecimiento::all()->pluck('nombre_propiedad', 'id'))
                          ->searchable()
                          ->required(),
                        
                        Forms\Components\TextInput::make('codigo_confirmacion')
                            ->label('Código de Confirmación')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        
                        Forms\Components\Select::make('estado')
                            ->label('Estado')
                            ->options([
                                'confirmada' => 'Confirmada',
                                'en_curso' => 'En Curso',
                                'completada' => 'Completada',
                                'cancelada' => 'Cancelada',
                            ])
                            ->default('confirmada')
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('Información del Huésped')
                    ->schema([
                        Forms\Components\TextInput::make('nombre_huesped')
                            ->label('Nombre del Huésped')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('email_huesped')
                            ->label('Email del Huésped')
                            ->email()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('telefono_huesped')
                            ->label('Teléfono del Huésped')
                            ->tel()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('numero_huespedes')
                            ->label('Número de Huéspedes')
                            ->numeric()
                            ->default(1)
                            ->minValue(1),
                    ])->columns(2),

                Forms\Components\Section::make('Fechas de Estadía')
                    ->schema([
                        Forms\Components\DatePicker::make('fecha_llegada')
                            ->label('Fecha de Llegada')
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $fechaSalida = $get('fecha_salida');
                                if ($state && $fechaSalida) {
                                    $llegada = \Carbon\Carbon::parse($state);
                                    $salida = \Carbon\Carbon::parse($fechaSalida);
                                    $noches = $llegada->diffInDays($salida);
                                    $set('numero_noches', $noches);
                                }
                            }),
                        
                        Forms\Components\DatePicker::make('fecha_salida')
                            ->label('Fecha de Salida')
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $fechaLlegada = $get('fecha_llegada');
                                if ($state && $fechaLlegada) {
                                    $llegada = \Carbon\Carbon::parse($fechaLlegada);
                                    $salida = \Carbon\Carbon::parse($state);
                                    $noches = $llegada->diffInDays($salida);
                                    $set('numero_noches', $noches);
                                }
                            }),
                        
                        Forms\Components\TextInput::make('numero_noches')
                            ->label('Número de Noches')
                            ->numeric()
                            ->default(1)
                            ->disabled()
                            ->dehydrated(),
                            // Esto asegura que se incluya en el formulario
                    ])->columns(3),

                Forms\Components\Section::make('Información Financiera')
                    ->schema([
                        Forms\Components\TextInput::make('pago_total')
                            ->label('Pago Total')
                            ->numeric()
                            ->prefix('$')
                            ->required(),
                        
                        Forms\Components\TextInput::make('ganancia_anfitrion')
                            ->label('Ganancia Anfitrión')
                            ->numeric()
                            ->prefix('$')
                            ->required(),
                        
                        Forms\Components\TextInput::make('tarifa_airbnb')
                            ->label('Tarifa Airbnb')
                            ->numeric()
                            ->prefix('$'),
                        
                        Forms\Components\TextInput::make('comision_airbnb')
                            ->label('Comisión Airbnb')
                            ->numeric()
                            ->prefix('$'),
                        
                        Forms\Components\TextInput::make('impuestos')
                            ->label('Impuestos')
                            ->numeric()
                            ->prefix('$'),
                        
                        Forms\Components\TextInput::make('tarifa_limpieza')
                            ->label('Tarifa de Limpieza')
                            ->numeric()
                            ->prefix('$'),
                    ])->columns(3),

                Forms\Components\Section::make('Estado de Limpieza y Notas')
                    ->schema([
                        Forms\Components\Select::make('estado_limpieza')
                            ->label('Estado de Limpieza')
                            ->options([
                                'pendiente' => 'Pendiente',
                                'en_proceso' => 'En Proceso',
                                'completada' => 'Completada',
                            ])
                            ->default('pendiente'),
                        
                        Forms\Components\Textarea::make('notas')
                            ->label('Notas')
                            ->rows(3),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('establecimiento.nombre_propiedad')
                    ->label('Establecimiento')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('codigo_confirmacion')
                    ->label('Código')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('nombre_huesped')
                    ->label('Huésped')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('fecha_llegada')
                    ->label('Llegada')
                    ->date()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('fecha_salida')
                    ->label('Salida')
                    ->date()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('numero_noches')
                    ->label('Noches')
                    ->suffix(' noches'),
                
                Tables\Columns\TextColumn::make('ganancia_anfitrion')
                    ->label('Ganancia')
                    ->money('COP')
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('estado')
                    ->label('Estado')
                    ->colors([
                        'primary' => 'confirmada',
                        'warning' => 'en_curso',
                        'success' => 'completada',
                        'danger' => 'cancelada',
                    ]),
                
                Tables\Columns\BadgeColumn::make('estado_limpieza')
                    ->label('Limpieza')
                    ->colors([
                        'warning' => 'pendiente',
                        'primary' => 'en_proceso',
                        'success' => 'completada',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'confirmada' => 'Confirmada',
                        'en_curso' => 'En Curso',
                        'completada' => 'Completada',
                        'cancelada' => 'Cancelada',
                    ]),
                
                Tables\Filters\SelectFilter::make('estado_limpieza')
                    ->label('Estado Limpieza')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'en_proceso' => 'En Proceso',
                        'completada' => 'Completada',
                    ]),
                
                Tables\Filters\Filter::make('fecha_llegada')
                    ->form([
                        Forms\Components\DatePicker::make('desde'),
                        Forms\Components\DatePicker::make('hasta'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['desde'], fn($q) => $q->where('fecha_llegada', '>=', $data['desde']))
                            ->when($data['hasta'], fn($q) => $q->where('fecha_llegada', '<=', $data['hasta']));
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('fecha_llegada', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}