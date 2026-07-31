<?php

namespace App\Policies;

use App\Models\TicketSoporte;
use App\Models\Usuario;

class TicketSoportePolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array($user->role, ['admin', 'tecnico', 'cliente']);
    }

    public function view(Usuario $user, TicketSoporte $ticket): bool
    {
        if ($user->role === 'admin') return true;
        if ($user->role === 'tecnico') return $user->empleado_id === $ticket->tecnico_id;
        if ($user->role === 'cliente') return $user->cliente_id === $ticket->cliente_id;

        return false;
    }

    public function create(Usuario $user): bool
    {
        return in_array($user->role, ['admin', 'cliente']);
    }

    public function update(Usuario $user, TicketSoporte $ticket): bool
    {
        if ($user->role === 'admin') return true;
        if ($user->role === 'tecnico') return $user->empleado_id === $ticket->tecnico_id;

        return false;
    }

    public function delete(Usuario $user, TicketSoporte $ticket): bool
    {
        return $user->role === 'admin';
    }
}
