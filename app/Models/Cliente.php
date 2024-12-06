<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
        protected $fillable = [
            'ci',
            'nombre',
            'celular',
        ];
    public function eventos()
    {
        return $this->hasMany(Evento::class, 'cliente_id');
    }

    public function requerimientos()
    {
        return $this->hasMany(Requerimiento::class, 'cliente_id');
        //hasMany
        //hasOne
        //belongsTo
        //belongsToMany
    }
}
