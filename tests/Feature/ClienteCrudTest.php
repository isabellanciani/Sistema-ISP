<?php

use App\Models\Cliente;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('puede crear un cliente', function () {
    $payload = [
        'documento_identidad' => '1234567890',
        'nombres' => 'Ana',
        'apellidos' => 'Ruiz',
        'direccion' => 'Av. Central 123',
        'telefono' => '0999999999',
        'email' => 'ana@example.com',
        'estado' => 'activo',
    ];

    $response = $this->post(route('clientes.store'), $payload);

    $response->assertRedirect(route('clientes.index'));
    $this->assertDatabaseHas('clientes', $payload);
});

test('valida campos requeridos en cliente', function () {
    $response = $this->post(route('clientes.store'), []);

    $response->assertSessionHasErrors([
        'documento_identidad',
        'nombres',
        'apellidos',
        'direccion',
        'telefono',
        'email',
        'estado',
    ]);
});

test('puede actualizar y eliminar un cliente', function () {
    $cliente = Cliente::factory()->create();

    $response = $this->put(route('clientes.update', $cliente), [
        'documento_identidad' => $cliente->documento_identidad,
        'nombres' => 'Nombre actualizado',
        'apellidos' => $cliente->apellidos,
        'direccion' => $cliente->direccion,
        'telefono' => $cliente->telefono,
        'email' => $cliente->email,
        'estado' => 'inactivo',
    ]);

    $response->assertRedirect(route('clientes.index'));
    $this->assertDatabaseHas('clientes', [
        'id' => $cliente->id,
        'nombres' => 'Nombre actualizado',
        'estado' => 'inactivo',
    ]);

    $deleteResponse = $this->delete(route('clientes.destroy', $cliente));

    $deleteResponse->assertRedirect(route('clientes.index'));
    $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
});
