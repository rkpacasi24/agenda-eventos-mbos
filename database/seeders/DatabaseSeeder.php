<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Categoria;
use App\Models\Ubicacion;

use App\Models\Evento;
use App\Models\Inventario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {  
        $this->call(RolSeeder::class);     
        $this->call(UserSeeder::class);
        $this->call(CategoriaSeeder::class);
        $this->call(MinisterioSeeder::class);
        $this->call(TipoSeeder::class);
        $this->call(UbicacionSeeder::class); 
        $this->call(ItemSeeder::class);
        $this->call(ClienteSeeder::class);
        $this->call(CuentaBancariaSeeder::class);
        $this->call(InventarioSeeder::class);
        $this->call(EventoSeeder::class);
        $this->call(RequerimientoSeeder::class);
        $this->call(PrestamoSeeder::class);
    }
}
