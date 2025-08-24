<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Models\Tenant;

class PropertyMapping extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'establecimiento_id',
        'airbnb_listing_title',
        'internal_name',
        'platform',
        'active',
        'notes',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Relación con Tenant
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    /**
     * Buscar propiedad por título de Airbnb
     */
    public static function findByAirbnbTitle($title)
    {
        return self::where('airbnb_listing_title', $title)
                   ->where('active', true)
                   ->where('platform', 'airbnb')
                   ->first();
    }

    /**
     * Buscar propiedad con búsqueda flexible
     */
    public static function findByTitle($title)
    {
        return self::where('airbnb_listing_title', 'LIKE', '%' . $title . '%')
                   ->where('active', true)
                   ->first();
    }
}