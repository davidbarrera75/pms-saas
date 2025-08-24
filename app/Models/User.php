<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Tenant;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    // Make sure 'tenant_id' can be mass-assigned
    protected $fillable = ['name', 'email', 'password', 'tenant_id'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- MÉTODOS CORREGIDOS PARA MULTI-TENANCY ---

    // This defines the relationship: A User belongs to one Tenant.
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    // This method, required by Filament, now correctly returns a Collection.
    public function getTenants(Panel $panel): Collection
    {
        // If the user has a tenant, return it inside a new collection.
        // Otherwise, return an empty collection.
        return $this->tenant ? new Collection([$this->tenant]) : new Collection();
    }

    // This security method now correctly checks if the user belongs to the tenant.
    public function canAccessTenant(Tenant $tenant): bool
    {
        return $this->tenant_id === $tenant->id;
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }
}