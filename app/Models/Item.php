<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nombre', 'descripcion', 'cantidad', 'categoria_id','estado'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // public function tipoEvento()
    // {
    //     return $this->belongsTo(TipoEvento::class, 'tipoEvento_id');
    // }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'item_id');
    }
}
