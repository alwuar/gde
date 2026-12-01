<?php

use App\Http\Controllers\Panel;
use App\Http\Controllers\Sitio;
use Illuminate\Support\Facades\Route;

// Sitio público
Route::get('/', [Sitio\InicioController::class, 'index'])->name('inicio');
Route::get('/experiencias', [Sitio\ExperienciaController::class, 'index'])->name('experiencias');
Route::get('/experiencias/{experiencia:slug}', [Sitio\ExperienciaController::class, 'show'])->name('experiencias.ver');
Route::get('/experiencias/{experiencia:slug}/calendario', [Sitio\ApartarController::class, 'calendario'])->middleware('throttle:60,1')->name('experiencias.calendario');
Route::post('/experiencias/{experiencia:slug}/apartar', [Sitio\ApartarController::class, 'apartar'])->middleware('throttle:6,10')->name('experiencias.apartar');
Route::get('/blog', [Sitio\BlogController::class, 'index'])->name('blog');
Route::get('/blog/categoria/{categoria}', [Sitio\BlogController::class, 'index'])->name('blog.categoria');
Route::get('/blog/{articulo:slug}', [Sitio\BlogController::class, 'show'])->name('blog.ver');
Route::get('/contacto', [Sitio\ContactoController::class, 'show'])->name('contacto');
Route::post('/contacto', [Sitio\ContactoController::class, 'enviar'])->middleware('throttle:5,10')->name('contacto.enviar');
Route::get('/whatsapp', [Sitio\ContactoController::class, 'whatsapp'])->name('whatsapp');
foreach (array_keys(config('gde.paginas_legales')) as $slug) {
    Route::get('/' . $slug, [Sitio\PaginaController::class, 'show'])->defaults('slug', $slug)->name('legal.' . $slug);
}
Route::get('/sitemap.xml', [Sitio\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [Sitio\SeoController::class, 'robots']);

// Panel de administración
Route::prefix('panel')->name('panel.')->group(function () {
    Route::get('/entrar', [Panel\SesionController::class, 'form'])->name('entrar');
    Route::post('/entrar', [Panel\SesionController::class, 'entrar'])->middleware('throttle:6,1');
    Route::post('/salir', [Panel\SesionController::class, 'salir'])->name('salir');

    Route::middleware('auth')->group(function () {
        Route::get('/', [Panel\ResumenController::class, 'index'])->name('resumen');
        Route::resource('experiencias', Panel\ExperienciaController::class)->except('show');
        Route::post('experiencias/{experiencia}/duplicar', [Panel\ExperienciaController::class, 'duplicar'])->name('experiencias.duplicar');
        Route::resource('categorias', Panel\CategoriaController::class)->except(['show', 'create']);
        Route::resource('articulos', Panel\ArticuloController::class)->except('show');
        Route::post('imagenes', [Panel\ArticuloController::class, 'subirImagen'])->name('imagenes.subir');
        Route::get('mensajes', [Panel\MensajeController::class, 'index'])->name('mensajes.index');
        Route::get('mensajes/{mensaje}', [Panel\MensajeController::class, 'show'])->name('mensajes.show');
        Route::delete('mensajes/{mensaje}', [Panel\MensajeController::class, 'destroy'])->name('mensajes.destroy');
        Route::get('paginas', [Panel\PaginaController::class, 'index'])->name('paginas.index');
        Route::get('paginas/{pagina}/editar', [Panel\PaginaController::class, 'edit'])->name('paginas.edit');
        Route::put('paginas/{pagina}', [Panel\PaginaController::class, 'update'])->name('paginas.update');
        Route::get('ajustes/{seccion?}', [Panel\AjustesController::class, 'edit'])->name('ajustes');
        Route::put('ajustes/{seccion}', [Panel\AjustesController::class, 'update'])->name('ajustes.update');
        Route::get('cuenta', [Panel\CuentaController::class, 'edit'])->name('cuenta');
        Route::put('cuenta', [Panel\CuentaController::class, 'update'])->name('cuenta.update');
    });
});
