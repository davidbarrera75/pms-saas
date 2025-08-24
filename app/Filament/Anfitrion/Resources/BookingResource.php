<?php

namespace App\Filament\Anfitrion\Resources;

use App\Filament\Anfitrion\Resources\BookingResource\Pages;
use App\Filament\Anfitrion\Resources\BookingResource\RelationManagers;
use App\Models\Booking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('establecimiento_id')
                    ->relationship('establecimiento', 'id')
                    ->required(),
                Forms\Components\TextInput::make('codigo_confirmacion')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('nombre_huesped')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email_huesped')
                    ->email()
                    ->maxLength(255),
                Forms\Components\TextInput::make('telefono_huesped')
                    ->tel()
                    ->maxLength(255),
                Forms\Components\DatePicker::make('fecha_llegada')
                    ->required(),
                Forms\Components\DatePicker::make('fecha_salida')
                    ->required(),
                Forms\Components\TextInput::make('numero_huespedes')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('numero_noches')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('pago_total')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('tarifa_airbnb')
                    ->numeric(),
                Forms\Components\TextInput::make('ganancia_anfitrion')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('comision_airbnb')
                    ->numeric(),
                Forms\Components\TextInput::make('impuestos')
                    ->numeric(),
                Forms\Components\TextInput::make('tarifa_limpieza')
                    ->numeric(),
                Forms\Components\TextInput::make('estado')
                    ->required(),
                Forms\Components\TextInput::make('estado_limpieza')
                    ->required(),
                Forms\Components\Textarea::make('notas')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('documentos'),
                Forms\Components\DateTimePicker::make('fecha_checkin'),
                Forms\Components\DateTimePicker::make('fecha_checkout'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('establecimiento.id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('codigo_confirmacion')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nombre_huesped')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email_huesped')
                    ->searchable(),
                Tables\Columns\TextColumn::make('telefono_huesped')
                    ->searchable(),
                Tables\Columns\TextColumn::make('fecha_llegada')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_salida')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('numero_huespedes')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('numero_noches')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('pago_total')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tarifa_airbnb')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ganancia_anfitrion')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('comision_airbnb')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('impuestos')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tarifa_limpieza')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('estado'),
                Tables\Columns\TextColumn::make('estado_limpieza'),
                Tables\Columns\TextColumn::make('fecha_checkin')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_checkout')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
