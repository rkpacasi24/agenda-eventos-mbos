<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Evento;

class EventoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Datos manuales de 10 eventos
        $eventos = [
            [
                'nombre' => 'Evento Corporativo',
                'descripcion' => 'Evento para la presentación de nuevos productos.',
                'fechahora_ini' => '2024-12-01 09:00:00',
                'fechahora_fin' => '2024-12-01 18:00:00',
                'fechahora_devolucion' => null,
                'precio' => 500.00,
                'limpieza' => true,
                'parqueo' => false,
                'banios' => true,
                'encargado' => 'Juan Pérez',
                'ubicacion_id' => 1,
                'tipo_id' => 1,
                'user_id' => 1,
                'ministerio_id' => 1,
                'cliente_id' => 1,
                'cuenta_id' => 1,
                'estado' => 'CONFIRMADO',
            ],
            [
                'nombre' => 'Fiesta Anual',
                'descripcion' => 'Fiesta anual de empleados.',
                'fechahora_ini' => '2024-12-10 19:00:00',
                'fechahora_fin' => '2024-12-10 23:59:00',
                'fechahora_devolucion' => null,
                'precio' => 800.00,
                'limpieza' => true,
                'parqueo' => true,
                'banios' => true,
                'encargado' => 'Ana García',
                'ubicacion_id' => 1,
                'tipo_id' => 2,
                'user_id' => 1,
                'ministerio_id' => 2,
                'cliente_id' => 2,
                'cuenta_id' => 1,
                'estado' => 'POR CONFIRMAR',
            ],
            [
                'nombre' => 'Reunión Directiva',
                'descripcion' => 'Reunión mensual del consejo directivo.',
                'fechahora_ini' => '2024-11-25 10:00:00',
                'fechahora_fin' => '2024-11-25 12:00:00',
                'fechahora_devolucion' => null,
                'precio' => 200.00,
                'limpieza' => false,
                'parqueo' => false,
                'banios' => true,
                'encargado' => 'Carlos López',
                'ubicacion_id' => 2,
                'tipo_id' => 3,
                'user_id' => 1,
                'ministerio_id' => 3,
                'cliente_id' => 3,
                'cuenta_id' => 1,
                'estado' => 'REALIZADO',
            ],
            [
                'nombre' => 'Seminario de Capacitación',
                'descripcion' => 'Capacitación para nuevos empleados.',
                'fechahora_ini' => '2024-11-28 08:00:00',
                'fechahora_fin' => '2024-11-28 15:00:00',
                'fechahora_devolucion' => null,
                'precio' => 600.00,
                'limpieza' => true,
                'parqueo' => false,
                'banios' => true,
                'encargado' => 'María Torres',
                'ubicacion_id' => 2,
                'tipo_id' => 4,
                'user_id' => 1,
                'ministerio_id' => 4,
                'cliente_id' => 4,
                'cuenta_id' => 1,
                'estado' => 'CONFIRMADO',
            ],
            [
                'nombre' => 'Concierto Benéfico',
                'descripcion' => 'Concierto para recaudar fondos.',
                'fechahora_ini' => '2024-12-15 20:00:00',
                'fechahora_fin' => '2024-12-15 23:59:00',
                'fechahora_devolucion' => null,
                'precio' => 1000.00,
                'limpieza' => true,
                'parqueo' => true,
                'banios' => true,
                'encargado' => 'Luis Martínez',
                'ubicacion_id' => 2,
                'tipo_id' => 5,
                'user_id' => 1,
                'ministerio_id' => 5,
                'cliente_id' => 5,
                'cuenta_id' => 1,
                'estado' => 'CONFIRMADO',
            ],
            [
                'nombre' => 'Taller de Liderazgo',
                'descripcion' => 'Taller para desarrollar habilidades de liderazgo.',
                'fechahora_ini' => '2024-12-05 09:00:00',
                'fechahora_fin' => '2024-12-05 17:00:00',
                'fechahora_devolucion' => null,
                'precio' => 700.00,
                'limpieza' => true,
                'parqueo' => false,
                'banios' => true,
                'encargado' => 'Roberto Vargas',
                'ubicacion_id' => 1,
                'tipo_id' => 2,
                'user_id' => 1,
                'ministerio_id' => 4,
                'cliente_id' => 1,
                'cuenta_id' => 1,
                'estado' => 'REALIZADO',
            ],
            // Puedes agregar más eventos aquí siguiendo el mismo formato
        ];

        // Insertar datos en la base de datos
        foreach ($eventos as $evento) {
            Evento::create($evento);
        }
    }
}
