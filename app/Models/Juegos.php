<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Juegos extends Model
{
    protected $fillable = ['titulo', 'fecha_salida', 'precio','empresa_id'];
    public function plataforma()
    {
        return $this->belongsToMany(Plataforma::class, 'platadorma_game', 'juego_id', 'plataforma_id');
    }
    public function empresa()
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }
}
