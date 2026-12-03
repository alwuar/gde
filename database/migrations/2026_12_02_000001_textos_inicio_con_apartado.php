<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Los textos del Inicio ahora hablan de apartar en línea. Si en el panel se guardó el texto anterior tal cual, se cambia
 * al nuevo; si el cliente ya lo había reescrito, se respeta.
 */
return new class extends Migration
{
    private const CAMBIOS = [
            'destacadas_texto' => ['Las favoritas de la temporada. Precio desde, sin sorpresas: el final se confirma por WhatsApp.', 'Las favoritas de la temporada. Elige tu fecha y aparta tu lugar en línea.'],
            'paso_1_titulo' => ['Elige', 'Explora'],
            'pasos_titulo' => ['De la idea a la experiencia en cuatro pasos, sin pagos en línea.', 'De la idea a la experiencia en cuatro pasos. Apartas hoy y confirmamos tu lugar.'],
            'paso_2_titulo' => ['Revisa', 'Elige fecha'],
            'paso_2_texto' => ['Precio desde, qué incluye y condiciones.', 'Revisa qué incluye y escoge un día con lugar en el calendario.'],
            'paso_3_titulo' => ['Solicita', 'Aparta'],
            'paso_3_texto' => ['WhatsApp abre con la experiencia ya escrita.', 'Pagas solo una parte; se retiene en tu tarjeta, no se cobra todavía.'],
            'paso_4_texto' => ['Te damos fecha, cupo y precio final.', 'En máximo 48 horas confirmamos con el proveedor. Si no hay lugar, se libera y no pagas nada.'],
    ];

    public function up(): void
    {
        foreach (self::CAMBIOS as $clave => [$antes, $ahora]) {
            DB::table('ajustes')->where('clave', $clave)->where('valor', $antes)->update(['valor' => $ahora]);
        }
        Cache::forget('ajustes');
    }

    public function down(): void
    {
        foreach (self::CAMBIOS as $clave => [$antes, $ahora]) {
            DB::table('ajustes')->where('clave', $clave)->where('valor', $ahora)->update(['valor' => $antes]);
        }
        Cache::forget('ajustes');
    }
};
