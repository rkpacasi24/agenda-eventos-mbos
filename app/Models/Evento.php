<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Evento extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'descripcion',
        'fechahora_ini',
        'fechahora_fin',
        'fechahora_devolucion',
        'descripcion_devolucion',
        'precio',
        'limpieza',
        'parqueo',
        'banios',
        'encargado',
        'ubicacion_id',
        'tipo_id',
        'user_id',
        'ministerio_id',
        'cliente_id',
        'cuenta_id',
        'estado',
    ];
    protected $casts = [
        'fechahora_ini' => 'datetime',
        'fechahora_fin' => 'datetime',
        'fechahora_devolucion' => 'datetime',
    ];

    public function tipo()
    {
        return $this->belongsTo(Tipo::class, 'tipo_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ministerio()
    {
        return $this->belongsTo(Ministerio::class, 'ministerio_id');
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'evento_id');
    }
    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'ubicacion_id');
    }
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
    public function cuenta()
    {
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }

}
