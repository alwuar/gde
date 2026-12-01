<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->string('slug')->unique();
            $t->string('descripcion')->nullable();
            $t->string('foto')->nullable();
            $t->unsignedInteger('orden')->default(0);
            $t->timestamps();
        });

        Schema::create('experiencias', function (Blueprint $t) {
            $t->id();
            $t->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $t->string('nombre');
            $t->string('slug')->unique();
            $t->string('zona', 30)->default('merida');
            $t->string('ubicacion')->nullable();
            $t->string('duracion_tipo', 20)->nullable();
            $t->string('duracion')->nullable();
            $t->string('horario')->nullable();
            $t->string('edad_minima')->nullable();
            $t->string('idiomas')->nullable();
            $t->decimal('precio_desde', 10, 2)->nullable();
            $t->string('moneda', 3)->default('MXN');
            $t->string('unidad', 10)->default('persona');
            $t->json('variantes')->nullable();
            $t->string('descripcion_corta', 300)->nullable();
            $t->text('descripcion')->nullable();
            $t->json('incluye')->nullable();
            $t->json('no_incluye')->nullable();
            $t->text('requisitos')->nullable();
            $t->text('recomendaciones')->nullable();
            $t->text('restricciones')->nullable();
            $t->text('cancelaciones')->nullable();
            $t->string('disponibilidad')->nullable();
            $t->string('foto')->nullable();
            $t->json('galeria')->nullable();
            $t->text('mensaje_whatsapp')->nullable();
            $t->boolean('destacada')->default(false);
            $t->string('estado', 12)->default('borrador');
            $t->unsignedInteger('orden')->default(0);
            $t->string('seo_titulo')->nullable();
            $t->string('seo_descripcion', 300)->nullable();
            $t->timestamps();
            $t->index(['estado', 'zona']);
        });

        Schema::create('articulos', function (Blueprint $t) {
            $t->id();
            $t->string('titulo');
            $t->string('slug')->unique();
            $t->string('categoria', 20)->default('guias');
            $t->string('resumen', 400)->nullable();
            $t->longText('contenido')->nullable();
            $t->string('portada')->nullable();
            $t->string('portada_alt')->nullable();
            $t->string('autor')->default('Equipo de El guía');
            $t->string('estado', 12)->default('borrador');
            $t->timestamp('publicado_en')->nullable();
            $t->boolean('destacado')->default(false);
            $t->string('seo_titulo')->nullable();
            $t->string('seo_descripcion', 300)->nullable();
            $t->timestamps();
            $t->index(['estado', 'publicado_en']);
        });

        Schema::create('articulo_experiencia', function (Blueprint $t) {
            $t->foreignId('articulo_id')->constrained('articulos')->cascadeOnDelete();
            $t->foreignId('experiencia_id')->constrained('experiencias')->cascadeOnDelete();
            $t->primary(['articulo_id', 'experiencia_id']);
        });

        Schema::create('ajustes', function (Blueprint $t) {
            $t->string('clave')->primary();
            $t->text('valor')->nullable();
        });

        Schema::create('mensajes', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->string('contacto');
            $t->string('motivo')->nullable();
            $t->text('mensaje');
            $t->string('ip', 45)->nullable();
            $t->timestamp('leido_en')->nullable();
            $t->timestamps();
        });

        Schema::create('paginas', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('titulo');
            $t->longText('contenido')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['paginas', 'mensajes', 'ajustes', 'articulo_experiencia', 'articulos', 'experiencias', 'categorias'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
