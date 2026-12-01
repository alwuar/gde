<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'slug', 'descripcion', 'foto', 'orden'];

    public function experiencias(): HasMany
    {
        return $this->hasMany(Experiencia::class);
    }
}
