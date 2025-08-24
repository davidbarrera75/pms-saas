<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;

enum LicenseStatus: string implements HasLabel, HasColor
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case EXPIRED = 'expired';
    case SUSPENDED = 'suspended';
    case TRIAL = 'trial';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ACTIVE => 'Activa',
            self::INACTIVE => 'Inactiva',
            self::EXPIRED => 'Expirada',
            self::SUSPENDED => 'Suspendida',
            self::TRIAL => 'Prueba',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::INACTIVE => 'gray',
            self::EXPIRED => 'danger',
            self::SUSPENDED => 'warning',
            self::TRIAL => 'info',
        };
    }
}