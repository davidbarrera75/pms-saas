<?php

namespace App\Filament\Anfitrion\Resources\EstablecimientoResource\Pages;

use App\Filament\Anfitrion\Resources\EstablecimientoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEstablecimiento extends EditRecord
{
    protected static string $resource = EstablecimientoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
