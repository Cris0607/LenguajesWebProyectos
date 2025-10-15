<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyectos extends Model
{
    protected $table = 'proyectos';

    // Permitir asignación masiva
    protected $fillable = ['nombre', 'descripcion'];

    // Desactiva timestamps si tu tabla no los tiene
    public $timestamps = false;
}
