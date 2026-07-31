<?php

namespace Database\Seeders;

use App\Models\ServicioAdicional;
use Illuminate\Database\Seeder;

class ServicioAdicionalSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            ['nombre' => 'IP Pública Fija', 'precio' => 15.00, 'descripcion' => 'Dirección IP estática para acceso remoto.'],
            ['nombre' => 'Filtro Parental Avanzado', 'precio' => 5.00, 'descripcion' => 'Control de contenidos para menores.'],
            ['nombre' => 'Soporte Premium 24/7', 'precio' => 20.00, 'descripcion' => 'Atención prioritaria técnica en todo momento.'],
            ['nombre' => 'Extensor Wi-Fi Mesh', 'precio' => 10.00, 'descripcion' => 'Mayor cobertura inalámbrica en el hogar.'],
        ];

        foreach ($servicios as $servicio) {
            ServicioAdicional::create($servicio);
        }
    }
}
