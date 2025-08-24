<?php

namespace App\Filament\Anfitrion\Resources;

use App\Filament\Anfitrion\Resources\EstablecimientoResource\Pages;
use App\Filament\Anfitrion\Resources\EstablecimientoResource\RelationManagers;
use App\Models\Establecimiento;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EstablecimientoResource extends Resource
{
    protected static ?string $model = Establecimiento::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nombre_propiedad')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('numero_rnt')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('descripcion')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('direccion')
                    ->maxLength(255),
                Forms\Components\TextInput::make('ciudad')
                    ->maxLength(255),
                Forms\Components\TextInput::make('pais')
                    ->required()
                    ->maxLength(255)
                    ->default('Colombia'),
                Forms\Components\TextInput::make('capacidad_huespedes')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('precio_base_noche')
                    ->numeric(),
                Forms\Components\TextInput::make('valor_aseo_mensual')
                    ->numeric(),
                Forms\Components\TextInput::make('estado')
                    ->required(),
                Forms\Components\TextInput::make('amenidades'),
                Forms\Components\TextInput::make('fotos'),
                Forms\Components\Textarea::make('notas')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre_propiedad')
                    ->searchable(),
                Tables\Columns\TextColumn::make('numero_rnt')
                    ->searchable(),
                Tables\Columns\TextColumn::make('direccion')
                    ->searchable(),
                Tables\Columns\TextColumn::make('ciudad')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pais')
                    ->searchable(),
                Tables\Columns\TextColumn::make('capacidad_huespedes')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('precio_base_noche')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('valor_aseo_mensual')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('estado'),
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
            'index' => Pages\ListEstablecimientos::route('/'),
            'create' => Pages\CreateEstablecimiento::route('/create'),
            'edit' => Pages\EditEstablecimiento::route('/{record}/edit'),
        ];
    }
}
