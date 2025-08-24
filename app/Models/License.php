<?php

namespace App\Models;

use App\Enums\LicenseStatus;
use App\Enums\PlanType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class License extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'plan_type',
        'license_type', // trial, basic, premium, enterprise
        'starts_at',
        'expires_at',
        'is_active',
        'max_properties',
        'price',
        'status',
        'notes',
    ];

    protected $casts = [
        'plan_type' => PlanType::class,
        'status' => LicenseStatus::class,
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    /**
     * Crear licencia con duración específica
     */
    public static function createWithDuration(
        string $tenantId,
        string $licenseType,
        string $durationType,
        int $durationValue,
        int $maxProperties = null
    ): self {
        $startsAt = now();
        
        // Calcular fecha de expiración
        $expiresAt = match($durationType) {
            'days' => $startsAt->copy()->addDays($durationValue),
            'months' => $startsAt->copy()->addMonths($durationValue),
            'years' => $startsAt->copy()->addYears($durationValue),
            default => $startsAt->copy()->addDays($durationValue),
        };

        // Determinar el plan type basado en license type
        $planType = match($licenseType) {
            'trial' => PlanType::BASIC,
            'basic' => PlanType::BASIC,
            'premium' => PlanType::PREMIUM,
            'enterprise' => PlanType::ENTERPRISE,
            default => PlanType::BASIC,
        };

        // Calcular propiedades máximas si no se especifica
        if ($maxProperties === null) {
            $maxProperties = match($licenseType) {
                'trial' => 2,
                'basic' => 10,
                'premium' => 50,
                'enterprise' => 999,
                default => 2,
            };
        }

        // Calcular precio
        $price = match($licenseType) {
            'trial' => 0,
            'basic' => 30000,
            'premium' => 150000,
            'enterprise' => 500000,
            default => 0,
        };

        return self::create([
            'tenant_id' => $tenantId,
            'license_type' => $licenseType,
            'plan_type' => $planType,
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'is_active' => true,
            'max_properties' => $maxProperties,
            'price' => $price,
            'status' => $licenseType === 'trial' ? LicenseStatus::TRIAL : LicenseStatus::ACTIVE,
        ]);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function isValid(): bool
    {
        return $this->is_active 
            && $this->status === LicenseStatus::ACTIVE
            && $this->expires_at->isFuture();
    }
}