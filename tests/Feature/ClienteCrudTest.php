<?php

use App\Models\Cliente;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('puede crear un cliente', function () {
    $admin = Usuario::factory()->create(['role' => 'admin']);

    $payload = [
        'documento_identidad' => '1234567890',
        'nombres' => 'Ana',
        'apellidos' => 'Ruiz',
        'direccion' => 'Av. Central 123',
        'telefono' => '0999999999',
        'email' => 'ana@example.com',
        'estado' => 'activo',
    ];

    $response = $this->actingAs($admin)->post(route('clientes.store'), $payload);

    $response->assertRedirect(route('clientes.index'));
    $this->assertDatabaseHas('clientes', $payload);
});

test('valida campos requeridos en cliente', function () {
    $admin = Usuario::factory()->create(['role' => 'admin']);

    $response = $this->actingAs($admin)->post(route('clientes.store'), []);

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
    $admin = Usuario::factory()->create(['role' => 'admin']);
    $cliente = Cliente::factory()->create();

    $response = $this->actingAs($admin)->put(route('clientes.update', $cliente), [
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

    $deleteResponse = $this->actingAs($admin)->delete(route('clientes.destroy', $cliente));

    $deleteResponse->assertRedirect(route('clientes.index'));
    $this->assertSoftDeleted('clientes', ['id' => $cliente->id]);
});
