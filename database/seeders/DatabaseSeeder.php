<?php

namespace Database\Seeders;

use App\Models\Articulo;
use App\Models\Categoria;
use App\Models\Experiencia;
use App\Models\Pagina;
use App\Models\User;
use App\Support\Ajustes;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Carga inicial: categorías, el catálogo base del brief, el artículo de Izamal y las páginas legales.
 * Los precios son de referencia: el cliente debe validarlos antes de publicar.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->administrador();
        $cats = $this->categorias();
        $exp = $this->experiencias($cats);
        $this->articulos($exp);
        $this->paginas();
        Ajustes::olvidar();
    }

    private function administrador(): void
    {
        $correo = env('ADMIN_EMAIL', 'admin@elguiadeexperiencias.com');
        if (User::where('email', $correo)->exists()) {
            return;
        }
        $clave = env('ADMIN_PASSWORD') ?: Str::password(14, symbols: false);
        User::create(['name' => 'Administrador', 'email' => $correo, 'password' => Hash::make($clave)]);
        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Usuario del panel: {$correo} · contraseña: {$clave} (cámbiala al entrar)");
        }
    }

    private function categorias(): array
    {
        $datos = [
            ['Aventura', 'aventura', 'Cuatrimotos, buggies y grutas', 'img/muestra/cuatrimoto.jpg'],
            ['Naturaleza', 'naturaleza', 'Flamingos, estrellas y cabalgatas', 'img/muestra/cabalgata.jpg'],
            ['Cultura e historia', 'cultura', 'Haciendas, pueblos y tradiciones', 'img/muestra/hacienda.jpg'],
            ['Agua y costa', 'agua-y-costa', 'Kayak, paddleboard y apnea', 'img/muestra/paddle-grupo.jpg'],
            ['Gastronomía', 'gastronomia', 'Cocina regional y sabores locales', null],
            ['Otras actividades', 'otras', 'Más formas de conocer Yucatán', null],
        ];
        $out = [];
        foreach ($datos as $i => [$nombre, $slug, $desc, $foto]) {
            $out[$slug] = Categoria::updateOrCreate(['slug' => $slug], ['nombre' => $nombre, 'descripcion' => $desc, 'foto' => $foto, 'orden' => $i]);
        }

        return $out;
    }

    private function experiencias(array $cats): array
    {
        $base = [
            'requisitos' => 'Llegar 15 minutos antes de la hora de salida. Traer identificación oficial.',
            'recomendaciones' => "Ropa ligera y traje de baño.\nCalzado cómodo que se pueda mojar.\nProtector solar y repelente biodegradables.",
            'restricciones' => 'No recomendada para personas con problemas cardiacos o embarazadas. Sujeta a condiciones del clima.',
            'cancelaciones' => 'Cambios de fecha sin costo con 48 horas de anticipación, sujetos a disponibilidad. Las condiciones de cancelación se confirman al reservar.',
            'disponibilidad' => 'Todos los días. Se confirma por WhatsApp.',
            'idiomas' => 'Español, inglés',
            'estado' => 'publicada',
        ];
        $lista = [
            ['Cuatrimotos y cenotes', 'cuatrimotos-y-cenotes', 'aventura', 'cenotes', 'Cuzamá', 'medio_dia', '5 horas', 1200, 'persona', true,
                'Recorre caminos de selva en cuatrimoto y termina nadando en cenotes con un guía local.',
                "Recorre caminos de selva baja en cuatrimoto y termina el día nadando en cenotes de la zona de Cuzamá. Un guía local te acompaña todo el trayecto y elige el mejor momento para entrar a cada cenote.\n\nNo necesitas experiencia previa: antes de salir hay una práctica de manejo y revisión de equipo.",
                ['Cuatrimoto individual o doble', 'Casco y chaleco salvavidas', 'Guía certificado', 'Acceso a los cenotes', 'Agua y fruta de temporada'],
                ['Transporte desde Mérida (opcional)', 'Comida', 'Propinas'],
                [['Cuatrimoto doble', 1800], ['Transporte desde Mérida', 350]],
                'img/muestra/cuatrimoto.jpg', ['img/muestra/cenote-nado.jpg', 'img/muestra/cenote-jungla.jpg', 'img/muestra/cenote-cueva.jpg', 'img/muestra/cenote-luz.jpg'], '12 años', '8:00 y 13:00'],
            ['Buggies y cenotes', 'buggies-y-cenotes', 'aventura', 'cenotes', 'Homún', 'medio_dia', '5 horas', 1350, 'persona', false,
                'Maneja un buggy por caminos de terracería y refréscate en cenotes de Homún.',
                "Una ruta en buggy por caminos de terracería entre la selva, con paradas para nadar en cenotes de Homún.\n\nIdeal para parejas y grupos de amigos que buscan algo de adrenalina sin perderse el agua cristalina.",
                ['Buggy para dos personas', 'Casco y chaleco salvavidas', 'Guía', 'Acceso a cenotes'], ['Transporte desde Mérida', 'Comida'], [],
                'img/muestra/cenote-jungla-v.jpg', ['img/muestra/cenote-jungla.jpg', 'img/muestra/cenote-luz.jpg'], '16 años para manejar', null],
            ['Hacienda y cenotes', 'hacienda-y-cenotes', 'cultura', 'haciendas', 'Mérida y alrededores', 'dia_completo', 'Día completo', 1600, 'persona', true,
                'Conoce una hacienda henequenera y nada en cenotes cercanos en un solo día.',
                "Un día para entender la historia del henequén: recorrido por una antigua hacienda, su casa principal y la casa de máquinas, y tarde de cenotes en los alrededores.\n\nPerfecto para quien quiere combinar cultura y naturaleza sin prisas.",
                ['Transporte desde Mérida', 'Guía', 'Entrada a la hacienda', 'Acceso a cenotes'], ['Comida', 'Propinas'], [],
                'img/muestra/hacienda.jpg', ['img/muestra/cenote-nado.jpg', 'img/muestra/izamal-arcada.jpg'], null, '8:00'],
            ['Amanecer en paddleboard', 'amanecer-en-paddleboard', 'agua-y-costa', 'costa', 'Costa de Yucatán', 'horas', '3 horas', 950, 'persona', false,
                'Rema al amanecer en aguas tranquilas de la costa yucateca.',
                "Sal al agua antes de que salga el sol y rema en calma mientras el cielo cambia de color. Hay una explicación básica antes de empezar, así que es apta para principiantes.",
                ['Tabla y remo', 'Chaleco salvavidas', 'Instructor'], ['Transporte', 'Desayuno'], [],
                'img/muestra/paddle-sol.jpg', ['img/muestra/paddle-grupo.jpg'], '10 años', 'Al amanecer'],
            ['Cabalgata al atardecer', 'cabalgata-al-atardecer', 'naturaleza', 'merida', 'Mérida y alrededores', 'horas', '2 horas', 1100, 'persona', false,
                'Paseo a caballo al caer la tarde, con guía y caballos mansos.',
                "Un paseo tranquilo a caballo para ver el atardecer. Los caballos están acostumbrados a jinetes sin experiencia y el guía acompaña todo el recorrido.",
                ['Caballo', 'Guía', 'Casco'], ['Transporte', 'Propinas'], [],
                'img/muestra/cabalgata.jpg', [], '8 años', 'Por la tarde'],
            ['Apnea primer contacto', 'apnea-primer-contacto', 'agua-y-costa', 'cenotes', 'Cenotes de Yucatán', 'medio_dia', 'Medio día', 2400, 'persona', false,
                'Aprende a contener la respiración y a bajar con seguridad en un cenote.',
                "Una introducción a la apnea con instructor: respiración, relajación y primeros descensos en las aguas tranquilas de un cenote.",
                ['Instructor certificado', 'Equipo de apnea', 'Acceso al cenote'], ['Transporte', 'Comida'], [],
                'img/muestra/apnea.jpg', ['img/muestra/cenote-luz.jpg'], '14 años', null],
            ['Observación estelar', 'observacion-estelar', 'naturaleza', 'otras', 'Lejos de la ciudad', 'noche', 'Noche', 900, 'persona', false,
                'Una noche lejos de las luces de la ciudad para mirar el cielo.',
                "Salimos de la ciudad para encontrar un cielo oscuro y conocer constelaciones, planetas y la historia de cómo los mayas observaban el cielo.",
                ['Guía', 'Telescopio', 'Bebida caliente'], ['Transporte', 'Cena'], [],
                'img/muestra/estrellas.jpg', [], null, 'Después del atardecer'],
            ['Kayak en manglar', 'kayak-en-manglar', 'agua-y-costa', 'costa', 'Progreso', 'horas', '3 horas', 3200, 'grupo', true,
                'Rema entre manglares y conoce las aves de la costa.',
                "Un recorrido en kayak por canales de manglar, con paradas para observar aves y entender por qué este ecosistema es tan importante para la costa.",
                ['Kayaks', 'Chalecos salvavidas', 'Guía'], ['Transporte', 'Alimentos'], [],
                'img/muestra/kayak-manglar.jpg', [], '8 años', 'Mañana o tarde'],
            ['Flamingos en Celestún', 'flamingos-celestun', 'naturaleza', 'costa', 'Celestún', 'dia_completo', 'Día completo', 1450, 'persona', true,
                'Recorre en lancha la ría de Celestún para ver flamingos.',
                "Un día en Celestún para recorrer la ría en lancha, ver flamingos en su hábitat y terminar en la playa.",
                ['Transporte desde Mérida', 'Paseo en lancha', 'Guía'], ['Comida', 'Propinas'], [],
                'img/muestra/flamingos-v.jpg', ['img/muestra/flamingos.jpg'], null, '7:30'],
            ['Exploración de grutas', 'exploracion-de-grutas', 'aventura', 'otras', 'Sur de Yucatán', 'medio_dia', 'Medio día', 1250, 'persona', false,
                'Entra a grutas con formaciones de miles de años con un guía local.',
                "Una exploración guiada por grutas con estalactitas y estalagmitas, con lámparas y equipo de seguridad.",
                ['Guía', 'Casco y lámpara', 'Acceso a las grutas'], ['Transporte', 'Comida'], [],
                'img/muestra/grutas.jpg', [], '10 años', null],
        ];
        $out = [];
        foreach ($lista as $i => [$nombre, $slug, $cat, $zona, $ubic, $durTipo, $dur, $precio, $unidad, $dest, $corta, $desc, $incl, $noIncl, $var, $foto, $gal, $edad, $horario]) {
            $out[$slug] = Experiencia::updateOrCreate(['slug' => $slug], $base + [
                'categoria_id' => $cats[$cat]->id, 'nombre' => $nombre, 'zona' => $zona, 'ubicacion' => $ubic,
                'duracion_tipo' => $durTipo, 'duracion' => $dur, 'precio_desde' => $precio, 'unidad' => $unidad,
                'destacada' => $dest, 'descripcion_corta' => $corta, 'descripcion' => $desc, 'incluye' => $incl,
                'no_incluye' => $noIncl, 'variantes' => array_map(fn ($v) => ['nombre' => $v[0], 'precio' => $v[1]], $var),
                'foto' => $foto, 'galeria' => $gal, 'edad_minima' => $edad, 'horario' => $horario, 'orden' => $i,
            ]);
        }

        return $out;
    }

    private function articulos(array $exp): void
    {
        $izamal = Articulo::updateOrCreate(['slug' => 'izamal-la-ciudad-amarilla'], [
            'titulo' => 'Izamal, la ciudad amarilla: qué ver en un día',
            'categoria' => 'historia-y-cultura',
            'resumen' => 'Un convento levantado sobre una pirámide maya, calles color miel y una de las pirámides más grandes de la península, a una hora de Mérida.',
            'portada' => 'img/muestra/izamal-convento.jpg',
            'portada_alt' => 'Convento de San Antonio de Padua en Izamal, con su atrio y arcos amarillos',
            'estado' => 'publicado',
            'publicado_en' => now()->subDay(),
            'destacado' => true,
            'seo_titulo' => 'Izamal, la ciudad amarilla: qué ver en un día',
            'seo_descripcion' => 'Qué ver en Izamal en un día: el convento de San Antonio de Padua, la pirámide Kinich Kakmó, cómo llegar desde Mérida y consejos para tu visita.',
            'contenido' => <<<'HTML'
<p>Hay pueblos que se visitan y pueblos que se recuerdan por su color. Izamal, a unos 70 kilómetros al oriente de Mérida, es de los segundos: casi todas sus fachadas, arcos y bardas están pintados de un amarillo cálido que cambia de tono con la luz del día.</p>
<p>También la llaman la Ciudad de las Tres Culturas, porque en pocas cuadras conviven las pirámides mayas, la arquitectura colonial y la vida de un pueblo yucateco de hoy. En 2002 fue el primer Pueblo Mágico de Yucatán, y su nombre se relaciona con Itzamná, una de las deidades principales del mundo maya.</p>
<h2>Por qué Izamal es amarilla</h2>
<p>La versión más contada es que el pueblo se pintó de amarillo para recibir al papa Juan Pablo II, que visitó el convento en 1993. Desde entonces el color se volvió parte de su identidad y hoy se cuida como patrimonio: caminar por el centro es entrar a una postal que se repite en cada esquina.</p>
<figure><img src="/img/muestra/izamal-calle.jpg" alt="Calle empedrada de Izamal con fachadas amarillas y palmeras"><figcaption>Las calles del centro, con sus fachadas amarillas.</figcaption></figure>
<h2>El convento de San Antonio de Padua</h2>
<p>Es el corazón del pueblo. Fray Diego de Landa lo fundó en 1549 sobre el basamento de una gran pirámide maya, y para levantarlo se usaron piedras del edificio original; bajo las arcadas todavía se reconocen algunas con grabados prehispánicos.</p>
<p>Su atrio, rodeado por 75 arcos, se considera el atrio cerrado más grande de América y el segundo del mundo, después del de la plaza de San Pedro en el Vaticano. Se sube por rampas desde la plaza principal y, al atardecer, la luz pinta los arcos de un amarillo más intenso.</p>
<figure><img src="/img/muestra/izamal-arcada.jpg" alt="Arcada del convento de San Antonio de Padua en Izamal"><figcaption>La arcada del convento, frente al atrio.</figcaption></figure>
<h2>Kinich Kakmó y las pirámides del centro</h2>
<p>A tres cuadras del convento está Kinich Kakmó, dedicada al dios solar. Por la superficie de su base es considerada la pirámide más grande de la península de Yucatán, y desde lo alto se ve el pueblo entero entre la selva baja. Muy cerca están otras estructuras, como Itzamatul y Habuk, que recuerdan que Izamal fue un centro ceremonial importante mucho antes de la llegada de los españoles.</p>
<blockquote>Consejo del guía: sube a Kinich Kakmó temprano, antes de las 10 de la mañana. Los escalones son altos y a mediodía la piedra se calienta: lleva calzado cerrado, sombrero y agua.</blockquote>
<h2>Un día en Izamal</h2>
<ol>
<li><strong>Mañana:</strong> sube a Kinich Kakmó y luego desayuna en el mercado, frente a la plaza principal.</li>
<li><strong>Media mañana:</strong> recorre el convento y su atrio con calma, antes de que el sol esté en lo alto.</li>
<li><strong>Tarde:</strong> pasea por el centro en calesa, visita los talleres de artesanos y prueba la cocina yucateca en alguno de los restaurantes del centro.</li>
<li><strong>Atardecer y noche:</strong> vuelve al convento para ver los arcos iluminados. Algunas noches se presenta en el atrio el espectáculo de luz y sonido «La luz de los mayas»; confirma días y horario antes de ir.</li>
</ol>
<h2>Consejos para tu visita</h2>
<ul>
<li><strong>Cómo llegar:</strong> en auto es cerca de una hora desde Mérida. Si prefieres no manejar, puedes ir en un recorrido que incluya transporte.</li>
<li><strong>Cuándo ir:</strong> de noviembre a marzo el calor es más amable. En junio se celebra a San Antonio de Padua y en diciembre la fiesta de la Inmaculada Concepción, con el pueblo lleno de visitantes.</li>
<li><strong>Qué llevar:</strong> ropa ligera, protector solar, sombrero y efectivo para el mercado y las calesas.</li>
<li><strong>Combínalo:</strong> Izamal se une fácil con una hacienda o un cenote de la zona para hacer un día completo.</li>
</ul>
HTML,
        ]);
        $izamal->experiencias()->sync([$exp['hacienda-y-cenotes']->id, $exp['cuatrimotos-y-cenotes']->id, $exp['observacion-estelar']->id]);

        // Ideas de artículos para el equipo editorial: quedan como borrador hasta que se escriban.
        $borradores = [
            ['Cenotes abiertos, semiabiertos y de caverna', 'naturaleza', 'img/muestra/cenote-luz.jpg', 'Cómo distinguirlos y cuál elegir según tu nivel de nado y la hora del día.', ['cuatrimotos-y-cenotes', 'apnea-primer-contacto']],
            ['Qué llevar a tu primera aventura en la selva', 'guias', 'img/muestra/cuatrimoto.jpg', 'Ropa, calzado, repelente biodegradable y lo que conviene dejar en el hotel.', ['cuatrimotos-y-cenotes', 'buggies-y-cenotes']],
            ['Haciendas henequeneras: del oro verde al descanso', 'historia-y-cultura', 'img/muestra/hacienda.jpg', 'La historia del henequén y cómo visitar una hacienda hoy.', ['hacienda-y-cenotes']],
            ['Celestún y sus flamingos: cuándo ir', 'naturaleza', 'img/muestra/flamingos.jpg', 'La mejor temporada para ver flamingos y cómo es el paseo por la ría.', ['flamingos-celestun']],
            ['Noche de estrellas lejos de la ciudad', 'experiencias', 'img/muestra/estrellas.jpg', 'Qué se ve en el cielo de Yucatán en una noche despejada.', ['observacion-estelar']],
        ];
        foreach ($borradores as [$titulo, $cat, $portada, $resumen, $rel]) {
            $a = Articulo::updateOrCreate(['slug' => Str::slug($titulo)], [
                'titulo' => $titulo, 'categoria' => $cat, 'portada' => $portada, 'portada_alt' => $titulo,
                'resumen' => $resumen, 'estado' => 'borrador', 'contenido' => '<p>' . $resumen . '</p>',
            ]);
            $a->experiencias()->sync(collect($rel)->map(fn ($s) => $exp[$s]->id)->all());
        }
    }

    private function paginas(): void
    {
        foreach (config('gde.paginas_legales') as $slug => $titulo) {
            Pagina::firstOrCreate(['slug' => $slug], [
                'titulo' => $titulo,
                'contenido' => '<p>[Contenido pendiente. Edítalo en el panel, en Páginas legales.]</p>',
            ]);
        }
    }
}
