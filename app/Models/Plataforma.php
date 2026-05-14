<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plataforma extends Model
{
    protected $table = 'plataforma';
    protected $fillable = ['nom'];

    public function juegos(){
        return $this->belongsToMany(Juegos::class);
    }
}
