<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    protected $table = 'mensajes';

    protected $fillable = ['nombre', 'contacto', 'motivo', 'mensaje', 'ip', 'leido_en'];

    protected $casts = ['leido_en' => 'datetime'];
}
