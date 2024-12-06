<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    public function definition()
    {
        return [
            'nombre' => $this->faker->name,
            'ci' => $this->faker->unique()->numberBetween(1000000, 99999999),
            'celular' => $this->faker->phoneNumber,
            // Agrega otros campos si es necesario
        ];
    }
}
