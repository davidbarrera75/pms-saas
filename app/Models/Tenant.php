<?php

namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\Tenant as TenantContract;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Illuminate\Database\Eloquent\Builder;

class Tenant extends BaseTenant implements TenantContract
{
    use HasDatabase, HasDomains;

    protected $fillable = [
        'id',
        'company_name',
        'contact_email',
        'contact_phone',
        'status',
        'trial_ends_at',
        'max_properties',
        'notes',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
        'trial_ends_at' => 'datetime',
        'max_properties' => 'integer',
    ];

    /**
     * Verificar si el tenant está en período de prueba
     */
    public function isTrial(): bool
    {
        // Verificar si hay una licencia de tipo trial activa
        $hasTrialLicense = $this->licenses()
            ->where('license_type', 'trial')
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->exists();

        // O verificar si trial_ends_at está definido y no ha expirado
        $inTrialPeriod = $this->trial_ends_at && $this->trial_ends_at->isFuture();

        return $hasTrialLicense || $inTrialPeriod;
    }

    /**
     * Obtener días restantes de prueba
     */
    public function trialDaysRemaining(): int
    {
        if (!$this->isTrial()) {
            return 0;
        }

        if ($this->trial_ends_at) {
            return max(0, now()->diffInDays($this->trial_ends_at, false));
        }

        // Si no hay trial_ends_at, buscar en la licencia
        $trialLicense = $this->licenses()
            ->where('license_type', 'trial')
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();

        if ($trialLicense) {
            return max(0, now()->diffInDays($trialLicense->expires_at, false));
        }

        return 0;
    }

    /**
     * Scope para tenants activos
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Verificar si el tenant está activo
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Relación con usuarios (en la base de datos central)
     */
    public function users()
    {
        return $this->hasMany(User::class, 'tenant_id', 'id');
    }

    /**
     * Relación con licencias (en la base de datos central)
     */
    public function licenses()
    {
        return $this->hasMany(License::class, 'tenant_id', 'id');
    }

    /**
     * Relación con la licencia activa actual
     */
    public function activeLicense()
    {
        return $this->hasOne(License::class, 'tenant_id', 'id')
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->latest();
    }

    /**
     * Obtener el conteo de establecimientos
     */
    public function getEstablecimientosCountAttribute(): int
    {
        try {
            $count = 0;
            $this->run(function () use (&$count) {
                $count = \App\Models\Establecimiento::count();
            });
            return $count;
        } catch (\Exception $e) {
            return 0;
        }
    }
}