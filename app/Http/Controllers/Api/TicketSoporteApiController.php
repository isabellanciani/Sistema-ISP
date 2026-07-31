<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketSoporteResource;
use App\Models\TicketSoporte;
use Illuminate\Http\Request;

class TicketSoporteApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = TicketSoporte::with(['cliente', 'tecnico']);

        if ($user->role === 'tecnico') {
            $query->where('tecnico_id', $user->empleado_id);
        } elseif ($user->role === 'cliente') {
            $query->where('cliente_id', $user->cliente_id);
        }

        return TicketSoporteResource::collection($query->get());
    }

    public function updateEstado(Request $request, TicketSoporte $ticket)
    {
        $request->validate([
            'estado' => 'required|in:abierto,en_proceso,resuelto'
        ]);

        $ticket->update(['estado' => $request->estado]);

        return new TicketSoporteResource($ticket);
    }
}
