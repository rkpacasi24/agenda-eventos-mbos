<?php

namespace Database\Seeders;

use App\Models\Ministerio;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MinisterioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ministerio::create([
            'nombre' => 'Asociacion Ministerial' 
        ]);
        Ministerio::create([
            'nombre' => 'Asuntos Públicos y Libertad Religiosa' 
        ]);
        Ministerio::create([
            'nombre' => 'Comunicación' 
        ]);
        Ministerio::create([
            'nombre' => 'Educación Adventista' 
        ]);
        Ministerio::create([
            'nombre' => 'Escuela Sabatica' 
        ]);
        Ministerio::create([
            'nombre' => 'Mayordomía' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio de Capellinía Adventista' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio de Familia' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio de la Mujer' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio de Publicaciones' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio de Salud' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio Infantil y del Adolescente' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio Joven' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio Personal' 
        ]);
        
        Ministerio::create([
            'nombre' => 'Ministerio de Aventureros' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio de Conquistadores' 
        ]);
        Ministerio::create([
            'nombre' => 'Ministerio de Música' 
        ]);
        Ministerio::create([
            'nombre' => 'Otros' 
        ]);
        Ministerio::create([
            'nombre' => 'MJ MCA MMUS' 
        ]);
    }
}
