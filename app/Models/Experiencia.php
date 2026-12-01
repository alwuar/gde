<?php

namespace App\Models;

use App\Support\Whatsapp;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Experiencia extends Model
{
    protected $table = 'experiencias';

    protected $guarded = ['id'];

    protected $casts = [
        'variantes' => 'array',
        'incluye' => 'array',
        'no_incluye' => 'array',
        'galeria' => 'array',
        'destacada' => 'boolean',
        'precio_desde' => 'decimal:2',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function articulos(): BelongsToMany
    {
        return $this->belongsToMany(Articulo::class);
    }

    public function scopePublicadas(Builder $q): Builder
    {
        return $q->where('estado', 'publicada');
    }

    public function getZonaNombreAttribute(): string
    {
        return config('gde.zonas.' . $this->zona, '');
    }

    public function getUnidadNombreAttribute(): string
    {
        return config('gde.unidades.' . $this->unidad, '');
    }

    /** "$1,200" o null si no hay precio. */
    public function getPrecioTextoAttribute(): ?string
    {
        return $this->precio_desde === null ? null : '$' . number_format((float) $this->precio_desde, 0);
    }

    /** Duración legible para tarjetas: el texto libre o el tipo. */
    public function getDuracionTextoAttribute(): ?string
    {
        return $this->duracion ?: config('gde.duraciones.' . $this->duracion_tipo);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }

    /** Todas las fotos: principal primero, luego la galería. */
    public function getFotosAttribute(): array
    {
        return array_values(array_filter(array_merge([$this->foto], $this->galeria ?? [])));
    }

    public function getEnlaceWhatsappAttribute(): string
    {
        return Whatsapp::enlace($this->mensaje_whatsapp ?: Whatsapp::mensajeReserva($this->nombre));
    }
}
