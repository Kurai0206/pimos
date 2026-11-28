<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_puede_iniciar_sesion_y_recibir_token(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@pimos.test',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'admin@pimos.test',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'token',
                'user' => [
                    'name',
                    'email',
                ],
            ]);
    }

    public function test_login_falla_con_credenciales_incorrectas(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@pimos.test',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'admin@pimos.test',
            'password' => 'clave_equivocada',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}