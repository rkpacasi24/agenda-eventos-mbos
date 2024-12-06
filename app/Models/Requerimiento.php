<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requerimiento extends Model
{
    use HasFactory;
    protected $fillable = [
        'descripcion',
        'fechahora_ini',
        'fechahora_fin',
        'fechahora_devolucion',
        'precio',
        'cliente_id',
        'cuenta_id',
        'user_id',
    ];
    public function cliente(){
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
    public function Cuenta(){
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function prestamos(){
        return $this->hasMany(Prestamo::class, 'requerimiento_id');
    }
    

}
