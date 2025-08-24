<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'establecimiento_id',
        'codigo_confirmacion',
        'nombre_huesped',
        'email_huesped',
        'telefono_huesped',
        'fecha_llegada',
        'fecha_salida',
        'numero_huespedes',
        'numero_noches',
        'pago_total',
        'tarifa_airbnb',
        'ganancia_anfitrion',
        'comision_airbnb',
        'impuestos',
        'tarifa_limpieza',
        'estado',
        'estado_limpieza',
        'notas',
        'documentos',
        'fecha_checkin',
        'fecha_checkout',
    ];

    protected $casts = [
        'fecha_llegada' => 'date',
        'fecha_salida' => 'date',
        'fecha_checkin' => 'datetime',
        'fecha_checkout' => 'datetime',
        'pago_total' => 'decimal:2',
        'tarifa_airbnb' => 'decimal:2',
        'ganancia_anfitrion' => 'decimal:2',
        'comision_airbnb' => 'decimal:2',
        'impuestos' => 'decimal:2',
        'tarifa_limpieza' => 'decimal:2',
        'documentos' => 'array',
    ];

    // Agregar después de los $casts
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            if ($booking->fecha_llegada && $booking->fecha_salida && is_null($booking->numero_noches)) {
                $llegada = Carbon::parse($booking->fecha_llegada);
                $salida = Carbon::parse($booking->fecha_salida);
                $booking->numero_noches = $llegada->diffInDays($salida);
            }
        });

        static::updating(function ($booking) {
            if ($booking->fecha_llegada && $booking->fecha_salida) {
                $llegada = Carbon::parse($booking->fecha_llegada);
                $salida = Carbon::parse($booking->fecha_salida);
                $booking->numero_noches = $llegada->diffInDays($salida);
            }
        });
    }

    // Relaciones
    public function establecimiento(): BelongsTo
    {
        return $this->belongsTo(Establecimiento::class);
    }

    public function cleaningTasks(): HasMany
    {
        return $this->hasMany(CleaningTask::class);
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->whereIn('estado', ['confirmada', 'en_curso']);
    }

    public function scopeEntreFechas($query, $inicio, $fin)
    {
        return $query->whereBetween('fecha_llegada', [$inicio, $fin])
                    ->orWhereBetween('fecha_salida', [$inicio, $fin]);
    }
}