<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'documento_identidad',
        'nombres',
        'apellidos',
        'direccion',
        'telefono',
        'email',
        'estado',
        'plan_id'
    ];

    public function equipos()
    {
        return $this->hasMany(EquipoInventario::class);
    }

    public function tickets()
    {
        return $this->hasMany(TicketSoporte::class);
    }

    public function facturas()
    {
        return $this->hasMany(Factura::class);
    }

    public function serviciosAdicionales()
    {
        return $this->belongsToMany(ServicioAdicional::class, 'cliente_servicio_adicional');
    }

    public function plan()
    {
        return $this->belongsTo(PlanServicio::class, 'plan_id');
    }
}
