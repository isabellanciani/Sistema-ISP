<?php

namespace App\Listeners;

use App\Events\ClienteCreado;
use App\Jobs\ProcesarNuevoCliente;

class RegistrarProcesamientoCliente
{
    public function handle(ClienteCreado $event): void
    {
        ProcesarNuevoCliente::dispatch($event->cliente, $event->password);
    }
}
