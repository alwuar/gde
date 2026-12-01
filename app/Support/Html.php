<?php

namespace App\Support;

/** Limpia el HTML del editor de artículos: solo etiquetas de texto y atributos seguros. */
class Html
{
    private const PERMITIDAS = ['p', 'br', 'h2', 'h3', 'strong', 'b', 'em', 'i', 'u', 'a', 'ul', 'ol', 'li', 'blockquote', 'figure', 'h1', 'figcaption', 'img', 'div', 'span', 'del'];

    private const ATRIBUTOS = ['a' => ['href', 'title'], 'img' => ['src', 'alt', 'width', 'height']];

    public static function limpiar(?string $html): string
    {
        if (! $html || trim($html) === '') {
            return '';
        }
        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="utf-8"?><div id="raiz">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $raiz = $doc->getElementById('raiz');
        self::recorrer($raiz);
        $salida = '';
        foreach ($raiz->childNodes as $n) {
            $salida .= $doc->saveHTML($n);
        }

        return self::normalizar($salida);
    }

    /** El editor escribe bloques <div> con <br><br>; en el sitio se guardan como párrafos <p>. */
    private static function normalizar(string $html): string
    {
        $html = preg_replace_callback('#<div>(.*?)</div>#s', function ($m) {
            $partes = preg_split('#(?:<br\s*/?>\s*){2,}#', $m[1]);

            return implode('', array_map(fn ($p) => trim($p) === '' ? '' : '<p>' . trim(preg_replace('#^(<br\s*/?>)+|(<br\s*/?>)+$#', '', trim($p))) . '</p>', $partes));
        }, $html);

        return trim(preg_replace('#<p>\s*</p>#', '', $html));
    }

    private static function recorrer(\DOMNode $nodo): void
    {
        foreach (iterator_to_array($nodo->childNodes) as $hijo) {
            if ($hijo instanceof \DOMElement) {
                $tag = strtolower($hijo->tagName);
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form'], true)) {
                    $nodo->removeChild($hijo);
                    continue;
                }
                if (! in_array($tag, self::PERMITIDAS, true)) {
                    self::recorrer($hijo);
                    while ($hijo->firstChild) {
                        $nodo->insertBefore($hijo->firstChild, $hijo);
                    }
                    $nodo->removeChild($hijo);
                    continue;
                }
                if ($tag === 'h1') {
                    $h2 = $hijo->ownerDocument->createElement('h2');
                    while ($hijo->firstChild) {
                        $h2->appendChild($hijo->firstChild);
                    }
                    $nodo->replaceChild($h2, $hijo);
                    $hijo = $h2;
                    $tag = 'h2';
                }
                $permitidos = self::ATRIBUTOS[$tag] ?? [];
                foreach (iterator_to_array($hijo->attributes) as $attr) {
                    $nombre = strtolower($attr->name);
                    if (! in_array($nombre, $permitidos, true)) {
                        $hijo->removeAttribute($attr->name);
                    } elseif (in_array($nombre, ['href', 'src'], true) && preg_match('/^\s*(javascript|data|vbscript):/i', $attr->value)) {
                        $hijo->removeAttribute($attr->name);
                    }
                }
                if ($tag === 'a' && preg_match('#^https?://#i', (string) $hijo->getAttribute('href')) && ! str_contains($hijo->getAttribute('href'), parse_url(config('app.url'), PHP_URL_HOST) ?? '###')) {
                    $hijo->setAttribute('rel', 'noopener');
                    $hijo->setAttribute('target', '_blank');
                }
                self::recorrer($hijo);
            } elseif ($hijo instanceof \DOMComment) {
                $nodo->removeChild($hijo);
            }
        }
    }

    /** Prepara HTML guardado para el editor (Trix): títulos como h1 y fotos como adjuntos con su pie. */
    public static function paraEditor(?string $html): string
    {
        $html = preg_replace(['#<h2([^>]*)>#', '#</h2>#'], ['<h1>', '</h1>'], (string) $html);

        return preg_replace_callback('#<figure[^>]*>\s*<img[^>]*src="([^"]+)"[^>]*>\s*(?:<figcaption[^>]*>(.*?)</figcaption>)?\s*</figure>#s', function ($m) {
            $adjunto = htmlspecialchars(json_encode(['contentType' => 'image/jpeg', 'url' => $m[1], 'href' => $m[1]], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), ENT_QUOTES);
            $atributos = htmlspecialchars(json_encode(['caption' => trim(strip_tags($m[2] ?? '')), 'presentation' => 'gallery'], JSON_UNESCAPED_UNICODE), ENT_QUOTES);

            return '<figure data-trix-attachment="' . $adjunto . '" data-trix-attributes="' . $atributos . '"></figure>';
        }, $html);
    }

    /** Índice del artículo: agrega id a cada h2 y devuelve [html, [[id, texto], ...]]. */
    public static function conIndice(string $html): array
    {
        $indice = [];
        $usados = [];
        $html = preg_replace_callback('#<h2>(.*?)</h2>#s', function ($m) use (&$indice, &$usados) {
            $texto = trim(strip_tags($m[1]));
            $id = \Illuminate\Support\Str::slug($texto) ?: 'seccion';
            while (isset($usados[$id])) {
                $id .= '-2';
            }
            $usados[$id] = true;
            $indice[] = [$id, $texto];

            return '<h2 id="' . $id . '">' . $m[1] . '</h2>';
        }, $html);

        return [$html, $indice];
    }
}
