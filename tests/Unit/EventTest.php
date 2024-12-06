<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Evento;
use App\Models\Cliente;
use App\Models\Ubicacion;
use App\Models\Ministerio;
use App\Models\Tipo;
use App\Models\Cuenta;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    
    public function test_it_can_create_a_new_event()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
    
        $response = $this->post('/eventos', [
            'nombre' => 'Evento Test',
            'cliente_id' => Cliente::factory()->create()->id,
            'fechahora_ini' => now()->addDay()->format('Y-m-d\TH:i'),
            'fechahora_fin' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'ubicacion' => Ubicacion::factory()->create()->id,
            'ministerio' => Ministerio::factory()->create()->id,
            'tipo' => Tipo::factory()->create()->id,
            'cuenta_id' => Cuenta::factory()->create()->id,
            'precio' => 150.00,
            'descripcion' => 'Evento de prueba',
        ]);
    
        $response->assertStatus(201);
        $this->assertDatabaseHas('eventos', ['nombre' => 'Evento Test']);
    }

}
