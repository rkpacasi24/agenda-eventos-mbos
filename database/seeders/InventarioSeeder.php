<?php

namespace Database\Seeders;

use App\Models\Inventario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventarioSeeder extends Seeder
{
    public function run()
    {
        // Datos completos para la tabla inventario
        $inventarios = [
            [
                'item_id' => 1,
                'codigo' => 'AL001',
                'descripcion' => 'Alfombra 1x2 Grande',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 1,
                'codigo' => 'AL002',
                'descripcion' => 'Alfombra 1x2 Grande',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 2,
                'codigo' => 'AL003',
                'descripcion' => 'Alfombra 5x2 Rectangular',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 2,
                'codigo' => 'AL004',
                'descripcion' => 'Alfombra 5x2 Rectangular',
                'estado' => 'DISPONIBLE',
            ],            [
                'item_id' => 3,
                'codigo' => 'AL005',
                'descripcion' => 'Alfombra 10x2 Rectangular Grande',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 4,
                'codigo' => 'AR001',
                'descripcion' => 'Arco de Futsal x 2 Deportivo',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 5,
                'codigo' => 'BA001',
                'descripcion' => 'Balones de Futsal Tamaño oficial',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 6,
                'codigo' => 'BA002',
                'descripcion' => 'Balones de Voleibol Oficial',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 7,
                'codigo' => 'BA003',
                'descripcion' => 'Bautisterio Extras',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 8,
                'codigo' => 'CA001',
                'descripcion' => 'Carrito de Silla Movible',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 9,
                'codigo' => 'CO001',
                'descripcion' => 'Cocina grande 3 ornillas Industrial',
                'estado' => 'DISPONIBLE',
            ],
            [
                'item_id' => 10,
                'codigo' => 'CL001',
                'descripcion' => 'Coller Refrigeración',
                'estado' => 'DISPONIBLE',
            ],
        ];

        // Insertar los datos en la tabla inventario
        DB::table('inventarios')->insert($inventarios);

        for($i= 1; $i<=1400; $i++){
            DB::table('inventarios')->insert(
                [
                    'item_id' => 30,
                    'codigo' => 'SILLA' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'descripcion' => 'Silla de plástico',
                    'estado' => 'DISPONIBLE',
                ]
            );
        }
    }
}
