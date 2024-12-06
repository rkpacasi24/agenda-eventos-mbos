<?php

namespace Database\Seeders;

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
                'descripcion' => 'Grande',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 1,
                'codigo' => 'AL002',
                'descripcion' => 'Grande',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 2,
                'codigo' => 'AL003',
                'descripcion' => 'Rectangular',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 2,
                'codigo' => 'AL004',
                'descripcion' => 'Rectangular',
                'estado' => 'Disponible',
            ],            [
                'item_id' => 3,
                'codigo' => 'AL005',
                'descripcion' => 'Rectangular Grande',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 4,
                'codigo' => 'AR001',
                'descripcion' => 'Deportivo',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 5,
                'codigo' => 'BA001',
                'descripcion' => 'Tamaño oficial',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 6,
                'codigo' => 'BA002',
                'descripcion' => 'Oficial',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 7,
                'codigo' => 'BA003',
                'descripcion' => 'Extras',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 8,
                'codigo' => 'CA001',
                'descripcion' => 'Movible',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 9,
                'codigo' => 'CO001',
                'descripcion' => 'Industrial',
                'estado' => 'Disponible',
            ],
            [
                'item_id' => 10,
                'codigo' => 'CL001',
                'descripcion' => 'Refrigeración',
                'estado' => 'Disponible',
            ],
        ];

        // Insertar los datos en la tabla inventario
        DB::table('inventarios')->insert($inventarios);
    }
}
