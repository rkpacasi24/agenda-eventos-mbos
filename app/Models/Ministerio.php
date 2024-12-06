<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ministerio extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
    ];
    public function eventos()
    {
        return $this->hasMany(Evento::class, 'ministerio_id');
    }
}
