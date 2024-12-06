<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuenta extends Model
{
    use HasFactory;
    protected $fillable = ['nrocuenta', 'nombre'];

    public function eventos()
    {
        return $this->hasMany(Evento::class, 'cuenta_id');
    }
    public function requerimientos(){
        return $this->hasMany(Requerimiento::class, 'cuenta_id');
    }
}
