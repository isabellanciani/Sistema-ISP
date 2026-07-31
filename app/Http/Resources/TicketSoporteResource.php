<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketSoporteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero_ticket' => $this->numero_ticket,
            'cliente' => [
                'id' => $this->cliente->id,
                'nombre_completo' => $this->cliente->nombres . ' ' . $this->cliente->apellidos,
            ],
            'descripcion_problema' => $this->descripcion_problema,
            'tecnico' => [
                'id' => $this->tecnico->id,
                'nombre' => $this->tecnico->nombre_completo,
            ],
            'fecha_reporte' => $this->fecha_reporte->format('Y-m-d H:i:s'),
            'estado' => $this->estado,
        ];
    }
}
