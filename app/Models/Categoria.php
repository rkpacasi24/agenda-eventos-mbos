<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categoria extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['nombre'];

    public function items()
    {
        return $this->hasMany(Item::class, 'categoria_id'); //relaciona el campo items.categoria_id con categorias.id 
    }
}
