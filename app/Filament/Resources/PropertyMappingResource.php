<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PropertyMappingResource\Pages;
use App\Filament\Resources\PropertyMappingResource\RelationManagers;
use App\Models\PropertyMapping;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PropertyMappingResource extends Resource
{
    protected static ?string $model = PropertyMapping::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('tenant_id')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('establecimiento_id')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('airbnb_listing_title')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('internal_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('platform')
                    ->required()
                    ->maxLength(255)
                    ->default('airbnb'),
                Forms\Components\Toggle::make('active')
                    ->required(),
                Forms\Components\Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('establecimiento_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('airbnb_listing_title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('internal_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('platform')
                    ->searchable(),
                Tables\Columns\IconColumn::make('active')
                    ->boolean(),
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
            'index' => Pages\ListPropertyMappings::route('/'),
            'create' => Pages\CreatePropertyMapping::route('/create'),
            'edit' => Pages\EditPropertyMapping::route('/{record}/edit'),
        ];
    }
}
