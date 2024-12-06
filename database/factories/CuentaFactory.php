<?php

namespace Database\Factories;

use App\Models\Cuenta;
use Illuminate\Database\Eloquent\Factories\Factory;

class CuentaFactory extends Factory
{
    protected $model = Cuenta::class;

    public function definition()
    {
        return [
            'nrocuenta' => $this->faker->numerify('##########'), // 10 dígitos aleatorios
            'nombre' => $this->faker->company,
        ];
    }
}
