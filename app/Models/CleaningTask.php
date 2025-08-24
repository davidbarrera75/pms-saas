<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CleaningTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'establecimiento_id',
        'assigned_user_id',
        'titulo',
        'descripcion',
        'prioridad',
        'estado',
        'fecha_programada',
        'fecha_completada',
        'costo',
        'notas',
        'fotos_antes',
        'fotos_despues',
    ];

    protected $casts = [
        'fecha_programada' => 'datetime',
        'fecha_completada' => 'datetime',
        'costo' => 'decimal:2',
        'fotos_antes' => 'array',
        'fotos_despues' => 'array',
    ];

    // Relaciones
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function establecimiento(): BelongsTo
    {
        return $this->belongsTo(Establecimiento::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePorPrioridad($query, $prioridad)
    {
        return $query->where('prioridad', $prioridad);
    }
}