<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TicketSoporte extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tickets_soporte';

    protected $fillable = [
        'numero_ticket',
        'cliente_id',
        'descripcion_problema',
        'tecnico_id',
        'fecha_reporte',
        'estado',
    ];

    protected $casts = [
        'fecha_reporte' => 'datetime',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class)->withTrashed();
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'tecnico_id');
    }
}
