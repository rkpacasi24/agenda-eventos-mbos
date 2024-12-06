<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::create([
            'nombre' => 'Moviliario' 
        ]);
        Categoria::create([
            'nombre' => 'Equipo de sonido y audiovisual' 
        ]);
        Categoria::create([
            'nombre' => 'Decorativo' 
        ]);
        Categoria::create([
            'nombre' => 'Deportivo' 
        ]);
        Categoria::create([
            'nombre' => 'Accesorios' 
        ]);
        Categoria::create([
            'nombre' => 'Fragil' 
        ]);
        Categoria::create([
            'nombre' => 'Extras' 
        ]);
    }
}
