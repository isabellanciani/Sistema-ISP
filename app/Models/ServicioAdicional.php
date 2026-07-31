<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicioAdicional extends Model
{
    use HasFactory;

    protected $table = 'servicios_adicionales';

    protected $fillable = [
        'nombre',
        'precio',
        'descripcion',
    ];

    public function clientes()
    {
        return $this->belongsToMany(Cliente::class, 'cliente_servicio_adicional');
    }
}
