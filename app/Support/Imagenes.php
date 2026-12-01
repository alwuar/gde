<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Guarda fotos subidas desde el panel en public/uploads (sin enlace simbólico, para cPanel),
 * reducidas a un ancho máximo y convertidas a WebP.
 */
class Imagenes
{
    public static function guardar(UploadedFile $archivo, string $carpeta, int $anchoMax = 2000): string
    {
        $dir = public_path('uploads/' . $carpeta);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $nombre = Str::slug(pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'foto';
        $nombre = Str::limit($nombre, 60, '') . '-' . Str::lower(Str::random(6));

        $origen = @imagecreatefromstring(file_get_contents($archivo->getRealPath()));
        if (! $origen) {
            // GD no pudo leerla: se guarda tal cual.
            $ext = strtolower($archivo->getClientOriginalExtension() ?: 'jpg');
            $archivo->move($dir, "$nombre.$ext");

            return "uploads/$carpeta/$nombre.$ext";
        }
        $origen = self::orientar($origen, $archivo->getRealPath());
        $w = imagesx($origen);
        $h = imagesy($origen);
        if ($w > $anchoMax) {
            $nh = (int) round($h * $anchoMax / $w);
            $nueva = imagecreatetruecolor($anchoMax, $nh);
            imagealphablending($nueva, false);
            imagesavealpha($nueva, true);
            imagecopyresampled($nueva, $origen, 0, 0, 0, 0, $anchoMax, $nh, $w, $h);
            imagedestroy($origen);
            $origen = $nueva;
        }
        imagewebp($origen, "$dir/$nombre.webp", 82);
        imagedestroy($origen);

        return "uploads/$carpeta/$nombre.webp";
    }

    public static function borrar(?string $ruta): void
    {
        if ($ruta && str_starts_with($ruta, 'uploads/') && is_file(public_path($ruta))) {
            @unlink(public_path($ruta));
        }
    }

    private static function orientar($img, string $ruta)
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($ruta);
        $o = $exif['Orientation'] ?? 1;

        return match ($o) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };
    }
}
