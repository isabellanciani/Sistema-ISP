<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoInventario extends Model
{
    use HasFactory;

    protected $table = 'equipos_inventario';

    protected $fillable = [
        'codigo_mac',
        'marca',
        'modelo',
        'estado',
        'cliente_id',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
