<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Manda todo el catálogo a Nerby (una vez, al conectar la llave; después se sincroniza solo al guardar en el panel)
Artisan::command('nerby:sincronizar', function () {
    if (! \App\Support\Nerby::activo()) {
        $this->error('Falta NERBY_LLAVE en el .env.');
        return 1;
    }
    foreach (\App\Models\Experiencia::orderBy('id')->get() as $e) {
        $this->line((\App\Support\Nerby::sincronizar($e) ? 'OK    ' : 'FALLÓ ') . $e->nombre);
    }
})->purpose('Manda las experiencias a Nerby para las pre-reservas');
