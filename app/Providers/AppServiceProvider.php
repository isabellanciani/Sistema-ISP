<?php

namespace App\Providers;

use App\Events\ClienteCreado;
use App\Listeners\RegistrarProcesamientoCliente;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Event::listen(
            ClienteCreado::class,
            RegistrarProcesamientoCliente::class
        );
    }
}
