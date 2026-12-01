<?php

namespace App\Support;

/** El único lugar donde se arma el enlace de WhatsApp; el número vive en Ajustes. */
class Whatsapp
{
    public static function numero(): string
    {
        return preg_replace('/\D+/', '', (string) Ajustes::get('whatsapp'));
    }

    public static function enlace(?string $texto = null): string
    {
        $texto ??= Ajustes::get('mensaje_whatsapp_general');
        $numero = self::numero();

        return 'https://wa.me/' . $numero . '?text=' . rawurlencode($texto);
    }

    public static function mensajeReserva(string $experiencia): string
    {
        return "Hola, me interesa reservar la siguiente experiencia:\n\n"
            . "Experiencia: {$experiencia}\n"
            . "Fecha deseada: [Por confirmar]\n"
            . "Número de participantes: [Por confirmar]\n\n"
            . 'Me gustaría conocer disponibilidad, precios y condiciones de reservación. ¡Gracias!';
    }
}
