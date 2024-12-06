<?php

namespace Database\Seeders;

use App\Models\Tipo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tipo::create([
            'nombre' => 'Social' 
        ]);
        Tipo::create([
            'nombre' => 'Espiritual' 
        ]);
        Tipo::create([
            'nombre' => 'Educativo' 
        ]);
        Tipo::create([
            'nombre' => 'Deportivo' 
        ]);
        Tipo::create([
            'nombre' => 'Corporativos' 
        ]);
    }
}
