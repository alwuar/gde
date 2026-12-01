<?php

namespace App\Support;

use App\Models\Experiencia;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Conexión con Nerby para las pre-reservas con apartado. El sitio manda su catálogo y pide el calendario; el cliente
 * aparta y paga en la página de Nerby (con el dominio de reservas del negocio). La llave solo vive en el servidor.
 */
class Nerby
{
    public static function activo(): bool
    {
        return filled(config('services.nerby.llave'));
    }

    private static function http(): PendingRequest
    {
        return Http::baseUrl(config('services.nerby.url') . '/api/experiencias/')->withToken((string) config('services.nerby.llave'))
            ->acceptJson()->timeout(8)->connectTimeout(4);
    }

    /** La experiencia en Nerby se llama por su id del sitio: no cambia aunque cambie el nombre o el slug */
    private static function clave(Experiencia $e): string
    {
        return (string) $e->id;
    }

    /** Manda (o actualiza) la experiencia. Regresa false si Nerby no contestó; el sitio sigue funcionando igual */
    public static function sincronizar(Experiencia $e): bool
    {
        if (! self::activo()) return false;
        try {
            $variantes = collect($e->variantes ?? [])->filter(fn ($v) => ! empty($v['nombre']) && ! empty($v['precio']))
                ->map(fn ($v) => ['nombre' => $v['nombre'], 'precio' => (float) $v['precio']])->values()->all();
            self::http()->put(self::clave($e), [
                'nombre' => $e->nombre, 'url' => route('experiencias.ver', $e), 'foto' => $e->foto ? asset($e->foto) : null,
                'precio' => (float) $e->precio_desde, 'unidad' => $e->unidad === 'grupo' ? 'grupo' : 'persona', 'variantes' => $variantes,
                'activa' => $e->estado === 'publicada',
            ])->throw();
            Cache::forever('nerby.cal.v.' . $e->id, (int) Cache::get('nerby.cal.v.' . $e->id, 0) + 1);   // calendario nuevo
            return true;
        } catch (Throwable $x) {
            report($x);
            return false;
        }
    }

    public static function quitar(Experiencia $e): void
    {
        if (self::activo()) rescue(fn () => self::http()->delete(self::clave($e))->throw(), null, true);
    }

    private static function claveCal(Experiencia $e, ?string $mes): string
    {
        return 'nerby.cal.' . $e->id . '.' . (int) Cache::get('nerby.cal.v.' . $e->id, 0) . '.' . ($mes ?: 'hoy');
    }

    /** Días y horarios de un mes (se guarda un minuto para no llamar a Nerby en cada visita) */
    public static function calendario(Experiencia $e, ?string $mes): ?array
    {
        if (! self::activo()) return null;
        return Cache::remember(self::claveCal($e, $mes), 60, function () use ($e, $mes) {
            try {
                return self::http()->get(self::clave($e) . '/calendario', array_filter(['mes' => $mes]))->throw()->json();
            } catch (Throwable $x) {
                report($x);
                return null;
            }
        });
    }

    /**
     * El cliente aparta: Nerby revisa la fecha, calcula los montos y regresa el enlace donde paga.
     * @return array{ok: bool, url?: string, mensaje?: string, errores?: array}
     */
    public static function apartar(Experiencia $e, array $d): array
    {
        if (! self::activo()) return ['ok' => false, 'mensaje' => 'Por ahora reservamos por WhatsApp.'];
        try {
            $r = self::http()->post(self::clave($e) . '/prereservas', $d);
        } catch (Throwable $x) {
            report($x);
            return ['ok' => false, 'mensaje' => 'No pudimos apartar en este momento. Intenta de nuevo o escríbenos por WhatsApp.'];
        }
        if ($r->successful() && $r->json('url')) {
            Cache::forget(self::claveCal($e, substr($d['fecha'], 0, 7)));
            return ['ok' => true, 'url' => $r->json('url')];
        }
        return ['ok' => false, 'mensaje' => $r->json('mensaje') ?: 'No pudimos apartar esa fecha. Elige otra o escríbenos por WhatsApp.', 'errores' => $r->json('errores') ?: []];
    }
}
