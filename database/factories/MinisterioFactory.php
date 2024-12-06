<?php

namespace Database\Factories;

use App\Models\Ministerio;
use Illuminate\Database\Eloquent\Factories\Factory;

class MinisterioFactory extends Factory
{
    protected $model = Ministerio::class;

    public function definition()
    {
        return [
            'nombre' => $this->faker->company,
        ];
    }
}
