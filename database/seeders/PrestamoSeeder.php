<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\Prestamo;
use Carbon\Carbon;

class PrestamoSeeder extends Seeder
{
    public function run()
    {
        // Primer préstamo a un evento
        Prestamo::create([
            'evento_id' => 1,
            'item_id' => 7,
            'inventario_id' => 7,
            'requerimiento_id' => null,
            'cantidad' => 1,
            'fechahora_ini' => '2024-12-01 09:00:00',
            'fechahora_fin' => '2024-12-01 18:00:00',
            'fechahora_devolucion' => '2024-12-02 09:00:00',
            'estado' => 'PRESTADO',
            'descripcion_devolucion'=> '',
        ]);



        // Segundo préstamo a otro evento
        Prestamo::create([
            'evento_id' => 2,
            'item_id' => 2,
            'inventario_id' => 2,
            'requerimiento_id' => null,
            'cantidad' => 1,
            'fechahora_ini' => '2024-12-10 10:00:00',
            'fechahora_fin' => '2024-12-10 20:00:00',
            'fechahora_devolucion' => '2024-12-11 10:00:00',
            'estado' => 'PRESTADO',
            'descripcion_devolucion'=> '',
        ]);


        Prestamo::create([
            'evento_id' => 4,
            'item_id' => 5,
            'inventario_id' => 5,
            'requerimiento_id' => null,
            'cantidad' => 1,
            'fechahora_ini' => '2024-12-15 08:00:00',
            'fechahora_fin' => '2024-12-15 20:00:00',
            'fechahora_devolucion' => '2024-12-16 08:00:00',
            'estado' => 'PRESTADO',
            'descripcion_devolucion'=> '',
        ]);

        Prestamo::create([
            'evento_id' => 5,
            'item_id' => 7,
            'inventario_id' => 7,
            'requerimiento_id' => null,
            'cantidad' => 5,
            'fechahora_ini' => '2024-12-12 09:00:00',
            'fechahora_fin' => '2024-12-12 17:00:00',
            'fechahora_devolucion' => '2024-12-13 09:00:00',
            'estado' => 'PRESTADO',
            'descripcion_devolucion'=> '',
        ]);


        Prestamo::create([
            'evento_id' => 3,
            'item_id' => 10,
            'inventario_id' => 10,
            'requerimiento_id' => null,
            'cantidad' => 1,
            'fechahora_ini' => '2024-12-25 09:00:00',
            'fechahora_fin' => '2024-12-25 18:00:00',
            'fechahora_devolucion' => '2024-12-26 09:00:00',
            'estado' => 'PRESTADO',
            'descripcion_devolucion'=> '',
        ]);
    }
}
