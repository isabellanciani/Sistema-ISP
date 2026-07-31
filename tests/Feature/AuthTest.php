<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitado_no_accede_al_dashboard(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_usuario_puede_loguearse(): void
    {
        $usuario = Usuario::factory()->create([
            'email' => 'test@test.com',
            'password' => bcrypt('123456'),
        ]);

        $response = $this->post('/login', [
            'email' => 'test@test.com',
            'password' => '123456',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($usuario);
    }
}
