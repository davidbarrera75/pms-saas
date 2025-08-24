<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PlanType: string implements HasLabel
{
    case BASIC = 'basic';
    case PROFESSIONAL = 'professional';
    case PREMIUM = 'premium';
    case ENTERPRISE = 'enterprise';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::BASIC => 'Plan Básico',
            self::PROFESSIONAL => 'Plan Profesional',
            self::PREMIUM => 'Plan Premium',
            self::ENTERPRISE => 'Plan Enterprise',
        };
    }

    public function getMaxProperties(): int
    {
        return match ($this) {
            self::BASIC => 1,
            self::PROFESSIONAL => 5,
            self::PREMIUM => 15,
            self::ENTERPRISE => 999,
        };
    }

    public function getPrice(): int
    {
        return match ($this) {
            self::BASIC => 30000,      // $30.000 COP
            self::PROFESSIONAL => 80000, // $80.000 COP
            self::PREMIUM => 150000,    // $150.000 COP
            self::ENTERPRISE => 500000,  // $500.000 COP
        };
    }

    public function getFeatures(): array
    {
        return match ($this) {
            self::BASIC => [
                '1 Propiedad',
                'Reportes básicos',
                'Soporte por email',
            ],
            self::PROFESSIONAL => [
                'Hasta 5 Propiedades',
                'Reportes avanzados',
                'Automatización con n8n',
                'Soporte prioritario',
            ],
            self::PREMIUM => [
                'Hasta 15 Propiedades',
                'Reportes completos',
                'API completa',
                'Automatización ilimitada',
                'Soporte 24/7',
            ],
            self::ENTERPRISE => [
                'Propiedades ilimitadas',
                'White label',
                'API personalizada',
                'Soporte dedicado',
                'Training incluido',
            ],
        };
    }
}