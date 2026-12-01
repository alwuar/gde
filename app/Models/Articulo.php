<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Articulo extends Model
{
    protected $table = 'articulos';

    protected $guarded = ['id'];

    protected $casts = [
        'publicado_en' => 'datetime',
        'destacado' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function experiencias(): BelongsToMany
    {
        return $this->belongsToMany(Experiencia::class);
    }

    /** Publicados y con fecha cumplida (las publicaciones programadas esperan su fecha). */
    public function scopePublicados(Builder $q): Builder
    {
        return $q->where('estado', 'publicado')->whereNotNull('publicado_en')->where('publicado_en', '<=', now());
    }

    public function getCategoriaNombreAttribute(): string
    {
        return config('gde.categorias_blog.' . $this->categoria, '');
    }

    public function getMinutosLecturaAttribute(): int
    {
        $palabras = str_word_count(strip_tags((string) $this->contenido));

        return max(1, (int) ceil($palabras / 200));
    }

    public function getPortadaUrlAttribute(): ?string
    {
        return $this->portada ? asset($this->portada) : null;
    }

    public function getProgramadoAttribute(): bool
    {
        return $this->estado === 'publicado' && $this->publicado_en && $this->publicado_en->isFuture();
    }
}
