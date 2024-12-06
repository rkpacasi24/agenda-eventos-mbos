<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_new_user()
    {
        // Datos del usuario de prueba
        $userData = [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => 'password123',
        ];

        // Simulación de una solicitud POST para crear un usuario
        $response = $this->post('/users', $userData);

        // Verifica que la respuesta tenga el código de estado 201 (creado)
        $response->assertStatus(201);

        // Comprueba que el usuario se haya guardado en la base de datos
        $this->assertDatabaseHas('users', [
            'name' => $userData['name'],
            'email' => $userData['email'],
        ]);
    }

    /** @test */
    public function it_cannot_create_a_user_with_invalid_data()
    {
        // Enviar datos incompletos o inválidos
        $response = $this->post('/users', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '',
        ]);

        // Verificar que se devuelva un código de estado 422 (error de validación)
        $response->assertStatus(422);

        // Verificar que no se haya creado el usuario en la base de datos
        $this->assertDatabaseMissing('users', [
            'email' => 'invalid-email',
        ]);
    }
}
