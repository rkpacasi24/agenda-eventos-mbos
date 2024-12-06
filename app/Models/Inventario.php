<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventario extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['codigo','descripcion', 'cantidad', 'item_id','estado'];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

}
