<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    use HasFactory;
    protected $fillable = ['nombre' , 'direccion'];

    public function eventos()
    {
        return $this->hasMany(Evento::class, 'evento_id');
    }
}
