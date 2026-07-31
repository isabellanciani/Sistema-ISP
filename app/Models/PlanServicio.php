<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanServicio extends Model
{
    use HasFactory;

    protected $table = 'planes_servicio';

    protected $fillable = [
        'nombre_plan',
        'velocidad_mbps',
        'precio_mensual',
        'descripcion',
    ];
}
