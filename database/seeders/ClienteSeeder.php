<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Datos ficticios de ejemplo.
     */
    public function run(): void
    {
        $clientes = [
            ['nombre' => 'Juan Pérez López',     'ci' => '1000001', 'celular' => '70000001'],
            ['nombre' => 'María Gómez Rojas',    'ci' => '1000002', 'celular' => '70000002'],
            ['nombre' => 'Carlos Mamani Quispe', 'ci' => '1000003', 'celular' => '70000003'],
            ['nombre' => 'Ana Flores Choque',    'ci' => '1000004', 'celular' => '70000004'],
            ['nombre' => 'Pedro Vargas Lima',    'ci' => '1000005', 'celular' => '70000005'],
            ['nombre' => 'Lucía Torres Ramos',   'ci' => '1000006', 'celular' => '70000006'],
        ];

        foreach ($clientes as $cliente) {
            Cliente::create($cliente);
        }
    }
}
