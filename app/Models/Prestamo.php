<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prestamo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'evento_id',
        'item_id',
        'requerimiento_id',
        'cantidad',
        'fechahora_ini',
        'fechahora_fin',
        'fechahora_devolucion',
        'estado'
    ];

    public function evento()
    {
        return $this->belongsTo(Evento::class, 'evento_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function pinventario()
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }

    public function requerimiento(){
        return $this->belongsTo(Requerimiento::class, 'requerimiento_id');
    }
}
