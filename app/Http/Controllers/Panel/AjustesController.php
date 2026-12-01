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
                ['inicio_palabra', 'Palabra grande del inicio', 'text', 'La palabra gigante sobre la foto principal.'],
                ['inicio_titulo', 'Titular', 'text', ''],
                ['inicio_subtitulo', 'Texto bajo el titular', 'text', ''],
                ['inicio_boton', 'Texto del botón', 'text', ''],
                ['inicio_foto', 'Foto principal', 'foto', 'Horizontal, mínimo 1920 px de ancho.'],
                ['experiencias_titulo', 'Título de la sección Experiencias', 'textarea', ''],
                ['nosotros_titulo', 'Título de Quiénes somos', 'textarea', ''],
                ['nosotros_texto', 'Texto de Quiénes somos', 'textarea', ''],
                ['dato_1_numero', 'Dato destacado: número', 'text', 'Opcional. Ejemplo: 2,000+'],
                ['dato_1_texto', 'Dato destacado: texto', 'text', 'Ejemplo: viajeros atendidos'],
                ['blog_titulo', 'Título del bloque del blog', 'text', ''],
                ['cta_titulo', 'Llamado final: título', 'text', ''],
                ['cta_texto', 'Llamado final: texto', 'textarea', ''],
                ['cta_foto', 'Llamado final: foto', 'foto', ''],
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
        $reglas = [];
        foreach ($secciones[$seccion][1] as [$clave, , $tipo]) {
            $reglas[$clave] = match ($tipo) {
                'email' => ['nullable', 'email', 'max:160'],
                'url' => ['nullable', 'url', 'max:300'],
                'foto' => ['nullable', 'image', 'max:12288'],
                'tel' => ['nullable', 'regex:/^[\d\s+()-]{8,20}$/'],
                default => ['nullable', 'string', 'max:2000'],
            };
        }
        $etiquetas = collect($secciones[$seccion][1])->mapWithKeys(fn ($c) => [$c[0] => mb_strtolower($c[1])])->all();
        $d = $request->validate($reglas, [], $etiquetas);

        $guardar = [];
        foreach ($secciones[$seccion][1] as [$clave, , $tipo]) {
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
