<?php

namespace Database\Factories;

use App\Models\Evento;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventoFactory extends Factory
{
    protected $model = Evento::class;

    public function definition()
    {
        return [
            'nombre' => $this->faker->sentence(3),
            'descripcion' => $this->faker->paragraph(),
            'fechahora_ini' => $this->faker->dateTimeBetween('+1 days', '+2 days'),
            'fechahora_fin' => $this->faker->dateTimeBetween('+2 days', '+3 days'),
            'tipo_id' => \App\Models\Tipo::factory(),
            'cliente_id' => \App\Models\Cliente::factory(),
            'ubicacion_id' => \App\Models\Ubicacion::factory(),
            'cuenta_id' => \App\Models\Cuenta::factory(),
            'precio' => $this->faker->randomFloat(2, 100, 1000),
            'estado' => 'CONFIRMADO',
        ];
    }
}
