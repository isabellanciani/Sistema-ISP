<?php

namespace App\Events;

use App\Models\Cliente;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ClienteCreado
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cliente;
    public $password;

    public function __construct(Cliente $cliente, string $password)
    {
        $this->cliente = $cliente;
        $this->password = $password;
    }
}
