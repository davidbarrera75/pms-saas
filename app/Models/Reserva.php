<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'establecimiento_id',
        'codigo_confirmacion',
        'nombre_huesped',
        'email_huesped',
        'telefono_huesped',
        'fecha_entrada',
        'fecha_salida',
        'numero_huespedes',
        'valor_total',
        'comision_airbnb',
        'ganancia_neta',
        'estado',
        'notas',
        'data_original', // JSON con todos los datos de n8n
    ];

    protected $casts = [
        'fecha_entrada' => 'date',
        'fecha_salida' => 'date',
        'valor_total' => 'decimal:2',
        'comision_airbnb' => 'decimal:2',
        'ganancia_neta' => 'decimal:2',
        'data_original' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function establecimiento()
    {
        return $this->belongsTo(Establecimiento::class);
    }
}