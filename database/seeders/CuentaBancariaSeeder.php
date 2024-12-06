<?php

namespace Database\Seeders;

use App\Models\Cuenta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CuentaBancariaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Datos ficticios de ejemplo.
     */
    public function run(): void
    {
        Cuenta::create([
            'nombre' => 'Banco de Ejemplo A',
            'nrocuenta' => '0000000001',
        ]);
        Cuenta::create([
            'nombre' => 'Banco de Ejemplo B',
            'nrocuenta' => '0000000002',
        ]);
    }
}
