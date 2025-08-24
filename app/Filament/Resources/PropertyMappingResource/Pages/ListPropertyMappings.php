<?php

namespace App\Filament\Resources\PropertyMappingResource\Pages;

use App\Filament\Resources\PropertyMappingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPropertyMappings extends ListRecords
{
    protected static string $resource = PropertyMappingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
