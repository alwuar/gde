<?php

namespace App\Support;

use App\Models\Ajuste;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Textos y datos que el equipo cambia desde el panel (Ajustes).
 * Cada clave tiene un valor por omisión para que el sitio funcione desde el primer día.
 */
class Ajustes
{
    public const DEFAULTS = [
        // Contacto
        'whatsapp' => '',
        'correo' => '',
        'correo_avisos' => '',
        'horario_atencion' => '',
        'zona_servicio' => 'Salidas desde Mérida a cenotes, haciendas, costa y otras zonas de Yucatán.',
        'instagram' => '',
        'facebook' => '',
        'tiktok' => '',
        'mensaje_whatsapp_general' => 'Hola, me gustaría recibir información sobre sus experiencias en Yucatán.',
        // Inicio
        'inicio_palabra' => 'Yucatán',
        'inicio_titulo' => 'Hay mucho más por descubrir',
        'inicio_subtitulo' => 'Cenotes, haciendas, manglares y costa en un solo lugar.',
        'inicio_boton' => 'Descubrir experiencias',
        'inicio_foto' => 'img/muestra/cenote-hero.jpg',
        'experiencias_etiqueta' => 'Experiencias',
        'experiencias_titulo' => 'Experiencias para conocer Yucatán por dentro. Elige por lo que te mueve.',
        'nosotros_etiqueta' => 'Quiénes somos',
        'nosotros_titulo' => 'No son solo paseos: son las historias, los caminos y el agua de Yucatán contados por quienes los recorren.',
        'nosotros_texto' => 'El guía de experiencias reúne actividades de aventura, naturaleza, cultura y costa para quien vive aquí y para quien llega por primera vez.',
        'total_texto' => 'experiencias para elegir',
        'dato_1_numero' => '',
        'dato_1_texto' => '',
        'dato_2_numero' => '',
        'dato_2_texto' => '',
        'destacadas_titulo' => 'Experiencias destacadas',
        'destacadas_texto' => 'Las favoritas de la temporada. Elige tu fecha y aparta tu lugar en línea.',
        'destacadas_boton' => 'Ver experiencia',
        'pasos_etiqueta' => 'Cómo reservar',
        'pasos_titulo' => 'De la idea a la experiencia en cuatro pasos. Apartas hoy y confirmamos tu lugar.',
        'paso_1_titulo' => 'Explora',
        'paso_1_texto' => 'Explora el catálogo y abre la ficha que te guste.',
        'paso_2_titulo' => 'Elige fecha',
        'paso_2_texto' => 'Revisa qué incluye y escoge un día con lugar en el calendario.',
        'paso_3_titulo' => 'Aparta',
        'paso_3_texto' => 'Pagas solo una parte; se retiene en tu tarjeta, no se cobra todavía.',
        'paso_4_titulo' => 'Confirma',
        'paso_4_texto' => 'En máximo 48 horas confirmamos con el proveedor. Si no hay lugar, se libera y no pagas nada.',
        'blog_etiqueta' => 'Descubriendo Yucatán',
        'blog_titulo' => 'Conoce el destino antes de llegar',
        'blog_enlace' => 'Leer el blog',
        'cta_titulo' => '¿No sabes cuál elegir?',
        'cta_texto' => 'Cuéntanos fechas, cuántos van y qué les gusta. Te recomendamos la experiencia ideal.',
        'cta_boton' => 'Escríbenos por WhatsApp',
        'cta_foto' => 'img/muestra/paddle-sol.jpg',
        // Catálogo
        'rangos_precio' => '',
        'aviso_precios' => 'Precios de referencia. El precio final y la disponibilidad se confirman por WhatsApp.',
        // Analítica y SEO
        'ga4_id' => '',
        'search_console' => '',
        'seo_descripcion' => 'Experiencias en Yucatán: cenotes, haciendas, manglares, costa y cultura. Elige tu actividad y resérvala por WhatsApp.',
    ];

    private static ?array $cache = null;

    public static function todos(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }
        $guardados = Cache::rememberForever('ajustes', function () {
            try {
                return Schema::hasTable('ajustes') ? Ajuste::pluck('valor', 'clave')->all() : [];
            } catch (\Throwable) {
                return [];
            }
        });

        return self::$cache = array_merge(self::DEFAULTS, array_filter($guardados, fn ($v) => $v !== null));
    }

    public static function get(string $clave, ?string $porOmision = null): ?string
    {
        $v = self::todos()[$clave] ?? null;

        return ($v === null || $v === '') ? $porOmision ?? $v : $v;
    }

    public static function guardar(array $valores): void
    {
        foreach ($valores as $clave => $valor) {
            Ajuste::updateOrCreate(['clave' => $clave], ['valor' => $valor]);
        }
        self::olvidar();
    }

    public static function olvidar(): void
    {
        Cache::forget('ajustes');
        self::$cache = null;
    }
}
