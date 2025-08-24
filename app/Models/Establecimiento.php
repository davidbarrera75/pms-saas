<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Establecimiento extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'nombre_propiedad',
        'rnt',
        'descripcion',
        'ciudad',
        'direccion',
        'valor_aseo_mensual',
        'numero_habitaciones',
        'numero_banos',
        'capacidad_huespedes',
        'amenidades',
        'notas',
        'activo',
    ];

    protected $casts = [
        'amenidades' => 'array',
        'activo' => 'boolean',
        'valor_aseo_mensual' => 'decimal:2',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}