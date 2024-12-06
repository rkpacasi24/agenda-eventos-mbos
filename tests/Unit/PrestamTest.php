<?php

namespace Tests\Unit;

use App\Models\Prestamo;
use App\Models\Item;
use App\Models\Inventario;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PrestamoTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test para la creación de un préstamo válido.
     */
    public function test_crear_prestamo_valido()
    {
        // Crear un usuario autenticado
        $user = User::factory()->create();
        $this->actingAs($user);

        $item = Item::factory()->create();
        Inventario::factory()->create([
            'item_id' => $item->id,
            'cantidad_disponible' => 10,
        ]);
        $data = [
            'item_id' => $item->id,
            'cantidad' => 5,
            'fechahora_ini' => now()->addDay(),
            'fechahora_fin' => now()->addDays(2),
        ];

        $response = $this->post(route('prestamo.store'), $data);

        $response->assertStatus(201);
        $this->assertDatabaseHas('prestamos', [
            'item_id' => $item->id,
            'cantidad' => 5,
        ]);
        $this->assertDatabaseHas('inventarios', [
            'item_id' => $item->id,
            'cantidad_disponible' => 5, // Se reduce en el inventario
        ]);
    }

    /**
     * Test para validar la cantidad disponible al crear un préstamo.
     */
    public function test_validar_cantidad_disponible()
    {
        $item = Item::factory()->create();
        Inventario::factory()->create([
            'item_id' => $item->id,
            'cantidad_disponible' => 3,
        ]);

        $data = [
            'item_id' => $item->id,
            'cantidad' => 5, // Mayor a lo disponible
            'fechahora_ini' => now()->addDay(),
            'fechahora_fin' => now()->addDays(2),
        ];

        // Crear el préstamo con cantidad inválida
        $response = $this->post(route('prestamo.store'), $data);

        // Validar el error
        $response->assertSessionHasErrors(['cantidad']);
        $this->assertDatabaseMissing('prestamos', [
            'item_id' => $item->id,
            'cantidad' => 5,
        ]);
    }

    /**
     * Test para la devolución de un préstamo y actualización del inventario.
     */
    public function test_devolver_prestamo_actualiza_inventario()
    {
        $item = Item::factory()->create();
        Inventario::factory()->create([
            'item_id' => $item->id,
            'cantidad_disponible' => 5,
        ]);

        // Crear el préstamo
        $prestamo = Prestamo::factory()->create([
            'item_id' => $item->id,
            'cantidad' => 3,
        ]);

        // Endpoint para devolver el préstamo
        $response = $this->put(route('prestamo.devolver', $prestamo->id));

        // Validar el resultado
        $response->assertStatus(200);
        $this->assertDatabaseHas('inventarios', [
            'item_id' => $item->id,
            'cantidad_disponible' => 8, // Se devuelve la cantidad prestada
        ]);
        $this->assertDatabaseHas('prestamos', [
            'id' => $prestamo->id,
            'estado' => 'devuelto',
        ]);
    }
}
