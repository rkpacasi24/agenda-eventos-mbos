<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Cuenta;

class CuentaTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_creates_a_cuenta()
    {
        Cuenta::factory()->create([
            'nrocuenta' => '1234567890',
            'nombre' => 'Cuenta de prueba',
        ]);

        $this->assertDatabaseHas('cuentas', [
            'nrocuenta' => '1234567890',
        ]);
    }
}
