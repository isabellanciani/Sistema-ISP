<?php

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $usuario = Usuario::factory()->create();
    $response = $this->actingAs($usuario)->get('/');

    $response->assertStatus(200);
});
