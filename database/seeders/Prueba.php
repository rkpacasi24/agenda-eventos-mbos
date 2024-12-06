<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Item;

class Prueba extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $model = new Categoria();
        $c1 = $model::find(1);

        //dd($c1->items);
        $j =1 ;

        foreach($c1->items as $i){
            echo $j++ . ") " .$i->nombre . "\n";
        }

        echo "\n";

        $mi = new Item();
        $item_2 = $mi::find(2);
        echo "item: " . $item_2->nombre . "\n";
        echo "nom cat: " . $item_2->categoria->nombre . "\n";
    }
}
