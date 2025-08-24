<?php

namespace App\Filament\Resources\TenantResource\Pages;

use App\Filament\Resources\TenantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTenants extends ListRecords
{
    protected static string $resource = TenantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Crear Anfitrión')
                ->icon('heroicon-o-plus'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Puedes agregar widgets aquí si quieres
        ];
    }

    public function getTitle(): string
    {
        return 'Anfitriones';
    }

    public function getHeading(): string
    {
        return 'Gestión de Anfitriones';
    }

    public function getSubheading(): ?string
    {
        return 'Administra los anfitriones del sistema y sus licencias';
    }
}