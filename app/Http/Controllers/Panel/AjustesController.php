<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Support\Ajustes;
use App\Support\Imagenes;
use Illuminate\Http\Request;

class AjustesController extends Controller
{
    /** Secciones del panel de Ajustes: clave => [título, campos]. Campo: [clave, etiqueta, tipo, ayuda]. */
    public static function secciones(): array
    {
        return [
            'contacto' => ['Contacto y redes', [
                ['whatsapp', 'Número de WhatsApp', 'tel', 'Con clave de país, sin espacios. Ejemplo: 529991234567. Es el único lugar donde se escribe el número: todos los botones lo usan.'],
                ['mensaje_whatsapp_general', 'Mensaje de WhatsApp general', 'textarea', 'Lo que aparece escrito al abrir WhatsApp desde el botón flotante, el pie y Contacto.'],
                ['correo', 'Correo de contacto', 'email', 'Se muestra en el sitio.'],
                ['correo_avisos', 'Correo para avisos del formulario', 'email', 'Aquí llegan los mensajes del formulario. Si lo dejas vacío, se usa el correo de contacto.'],
                ['horario_atencion', 'Horario de atención', 'text', 'Ejemplo: Lunes a sábado de 9:00 a 19:00.'],
                ['zona_servicio', 'Dónde operan', 'textarea', ''],
                ['instagram', 'Instagram', 'url', 'Enlace completo al perfil.'],
                ['facebook', 'Facebook', 'url', ''],
                ['tiktok', 'TikTok', 'url', ''],
            ]],
            'inicio' => ['Textos del Inicio', [
                ['#', 'Portada', 'grupo', 'La foto grande con la palabra gigante.'],
                ['inicio_palabra', 'Palabra grande', 'text', 'La palabra gigante sobre la foto. Mejor una sola palabra corta.'],
                ['inicio_titulo', 'Titular', 'text', 'Se une con el texto de abajo con un punto.'],
                ['inicio_subtitulo', 'Texto bajo el titular', 'text', ''],
                ['inicio_boton', 'Texto del botón', 'text', 'Lleva al catálogo de experiencias.'],
                ['inicio_foto', 'Foto principal', 'foto', 'Horizontal, mínimo 1920 px de ancho.'],
                ['#', 'Experiencias por categoría', 'grupo', 'Las categorías y sus fotos se cambian en Categorías.'],
                ['experiencias_etiqueta', 'Etiqueta', 'text', 'El texto chico con punto dorado a la izquierda.'],
                ['experiencias_titulo', 'Título', 'textarea', ''],
                ['#', 'Quiénes somos', 'grupo', ''],
                ['nosotros_etiqueta', 'Etiqueta', 'text', ''],
                ['nosotros_titulo', 'Título', 'textarea', ''],
                ['nosotros_texto', 'Texto', 'textarea', ''],
                ['total_texto', 'Texto junto al número de experiencias', 'text', 'El número se cuenta solo con las experiencias publicadas.'],
                ['dato_1_numero', 'Dato 1: número', 'text', 'Opcional. Ejemplo: 2,000+'],
                ['dato_1_texto', 'Dato 1: texto', 'text', 'Ejemplo: viajeros atendidos'],
                ['dato_2_numero', 'Dato 2: número', 'text', 'Opcional. Ejemplo: 8 años'],
                ['dato_2_texto', 'Dato 2: texto', 'text', 'Ejemplo: recorriendo Yucatán'],
                ['#', 'Experiencias destacadas', 'grupo', 'Cuáles salen se elige en cada experiencia con «Destacada».'],
                ['destacadas_titulo', 'Título', 'text', ''],
                ['destacadas_texto', 'Texto', 'textarea', ''],
                ['destacadas_boton', 'Texto del botón de cada tarjeta', 'text', ''],
                ['#', 'Cómo reservar', 'grupo', 'Los cuatro pasos.'],
                ['pasos_etiqueta', 'Etiqueta', 'text', ''],
                ['pasos_titulo', 'Título', 'textarea', ''],
                ['paso_1_titulo', 'Paso 1: título', 'text', ''],
                ['paso_1_texto', 'Paso 1: texto', 'text', ''],
                ['paso_2_titulo', 'Paso 2: título', 'text', ''],
                ['paso_2_texto', 'Paso 2: texto', 'text', ''],
                ['paso_3_titulo', 'Paso 3: título', 'text', ''],
                ['paso_3_texto', 'Paso 3: texto', 'text', ''],
                ['paso_4_titulo', 'Paso 4: título', 'text', ''],
                ['paso_4_texto', 'Paso 4: texto', 'text', ''],
                ['#', 'Blog', 'grupo', 'Los artículos que salen son los más recientes publicados.'],
                ['blog_etiqueta', 'Etiqueta', 'text', ''],
                ['blog_titulo', 'Título', 'text', ''],
                ['blog_enlace', 'Texto del enlace al blog', 'text', ''],
                ['#', 'Llamado final', 'grupo', 'La foto de abajo con el botón de WhatsApp.'],
                ['cta_titulo', 'Título', 'text', ''],
                ['cta_texto', 'Texto', 'textarea', ''],
                ['cta_boton', 'Texto del botón', 'text', ''],
                ['cta_foto', 'Foto', 'foto', 'Horizontal, mínimo 1920 px de ancho.'],
            ]],
            'catalogo' => ['Catálogo', [
                ['rangos_precio', 'Rangos del filtro de precio', 'text', 'Separados por coma. Ejemplo: 0-1000,1000-2000,2000- (el último sin tope).'],
                ['aviso_precios', 'Aviso bajo el catálogo', 'textarea', ''],
            ]],
            'analitica' => ['Analítica y SEO', [
                ['ga4_id', 'ID de Google Analytics 4', 'text', 'Empieza con G-. Al ponerlo aparece el aviso de cookies y se miden los clics a WhatsApp, filtros y formularios.'],
                ['search_console', 'Código de verificación de Search Console', 'text', 'Solo el valor de content de la etiqueta meta.'],
                ['seo_descripcion', 'Descripción del sitio para buscadores', 'textarea', 'Unos 155 caracteres.'],
            ]],
        ];
    }

    public function edit(?string $seccion = 'contacto')
    {
        $secciones = self::secciones();
        abort_unless(isset($secciones[$seccion]), 404);

        return view('panel.ajustes', ['seccion' => $seccion, 'secciones' => $secciones, 'valores' => Ajustes::todos()]);
    }

    public function update(Request $request, string $seccion)
    {
        $secciones = self::secciones();
        abort_unless(isset($secciones[$seccion]), 404);
        $campos = array_filter($secciones[$seccion][1], fn ($c) => $c[2] !== 'grupo');
        $reglas = [];
        foreach ($campos as [$clave, , $tipo]) {
            $reglas[$clave] = match ($tipo) {
                'email' => ['nullable', 'email', 'max:160'],
                'url' => ['nullable', 'url', 'max:300'],
                'foto' => ['nullable', 'image', 'max:12288'],
                'tel' => ['nullable', 'regex:/^[\d\s+()-]{8,20}$/'],
                default => ['nullable', 'string', 'max:2000'],
            };
        }
        $etiquetas = collect($campos)->mapWithKeys(fn ($c) => [$c[0] => mb_strtolower($c[1])])->all();
        $d = $request->validate($reglas, [], $etiquetas);

        $guardar = [];
        foreach ($campos as [$clave, , $tipo]) {
            if ($tipo === 'foto') {
                if ($request->hasFile($clave)) {
                    Imagenes::borrar(Ajustes::get($clave));
                    $guardar[$clave] = Imagenes::guardar($request->file($clave), 'sitio');
                }
                continue;
            }
            $valor = $d[$clave] ?? null;
            if ($clave === 'whatsapp' && $valor) {
                $valor = preg_replace('/\D+/', '', $valor);
            }
            $guardar[$clave] = $valor;
        }
        Ajustes::guardar($guardar);

        return back()->with('ok', 'Ajustes guardados.');
    }
}
