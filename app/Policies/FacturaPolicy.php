<?php

namespace App\Policies;

use App\Models\Factura;
use App\Models\Usuario;

class FacturaPolicy
{
    public function viewAny(Usuario $user): bool
    {
        return in_array($user->role, ['admin', 'cliente']);
    }

    public function view(Usuario $user, Factura $factura): bool
    {
        if ($user->role === 'admin') return true;
        if ($user->role === 'cliente') return $user->cliente_id === $factura->cliente_id;

        return false;
    }

    public function create(Usuario $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(Usuario $user, Factura $factura): bool
    {
        return $user->role === 'admin';
    }

    public function delete(Usuario $user, Factura $factura): bool
    {
        return $user->role === 'admin';
    }
}
