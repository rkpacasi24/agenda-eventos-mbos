<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UbicacionSeeder extends Seeder
{
    public function run()
    {
        DB::table('ubicacions')->insert([
            ['nombre' => 'Coliseo MBOS',
            'direccion'=>'Adra OFASA',
            'created_at' => now(),
            'updated_at' => now(),
            ],
            ['nombre' => 'Cancha de Futsal',
            'direccion'=>'Adra OFASA',
            'created_at' => now(),
            'updated_at' => now(),
            ],
            ['nombre' => 'Chancha de Voleibol',
            'direccion'=>'Adra OFASA',
            'created_at' => now(),
            'updated_at' => now(),
            ],
        ]);
    }
}
