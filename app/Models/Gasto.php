<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    public const CATEGORIAS = ['Alimentación', 'Transporte', 'Servicios', 'Ocio', 'Otros'];

    protected $fillable = ['concepto', 'monto', 'categoria', 'fecha'];

    protected $casts = ['fecha' => 'date'];
}