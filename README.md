# El guía de experiencias · sitio web

Sitio oficial de El guía de experiencias: catálogo de experiencias en Yucatán, blog «Descubriendo Yucatán», contacto y reservación por WhatsApp, con un panel para administrar el contenido sin programar.

## Tecnología

- Laravel 11 (PHP 8.2 o superior) con vistas Blade.
- MySQL en producción; SQLite para desarrollo y pruebas.
- Vite para CSS y JavaScript. Los archivos compilados (`public/build`) van en el repositorio, así que el servidor no necesita Node.
- Editor de artículos: Trix.
- Fotos: se guardan en `public/uploads`, reducidas a 2000 px y convertidas a WebP. No se usa `storage:link`.

## Secciones

| Sitio | Dirección |
| --- | --- |
| Inicio | `/` |
| Catálogo con buscador y filtros (categoría, zona, precio, duración) | `/experiencias` |
| Ficha de experiencia | `/experiencias/{slug}` |
| Blog y categorías | `/blog`, `/blog/categoria/{categoria}` |
| Artículo | `/blog/{slug}` |
| Contacto | `/contacto` |
| Páginas legales | `/aviso-de-privacidad`, `/terminos-y-condiciones`, `/politicas-de-reservacion` |
| Sitemap y robots | `/sitemap.xml`, `/robots.txt` |
| Panel | `/panel` |

Panel: Resumen, Experiencias (crear, editar, duplicar, archivar, destacar, fotos), Categorías, Blog (borrador, publicado o programado; experiencias relacionadas; SEO), Mensajes del formulario, Páginas legales, Ajustes (contacto y redes, textos del Inicio, catálogo, analítica) y Mi cuenta.

## Reservación por WhatsApp

El número se escribe una sola vez en **Panel › Ajustes › Contacto y redes**. Todos los botones lo toman de ahí (`App\Support\Whatsapp`). Cada ficha abre WhatsApp con este mensaje, salvo que la experiencia tenga uno propio:

```
Hola, me interesa reservar la siguiente experiencia:

Experiencia: [Nombre de la experiencia]
Fecha deseada: [Por confirmar]
Número de participantes: [Por confirmar]

Me gustaría conocer disponibilidad, precios y condiciones de reservación. ¡Gracias!
```

## Analítica

Al guardar el ID de Google Analytics 4 en **Ajustes › Analítica y SEO**, el sitio carga GA4 con Consent Mode v2 y muestra el aviso de cookies. Eventos que se envían:

| Evento | Cuándo |
| --- | --- |
| `ver_experiencia` | Se abre una ficha |
| `solicitar_reservacion` | Clic en «Solicitar reservación» |
| `clic_whatsapp` | Cualquier otro botón de WhatsApp (etiqueta: dónde) |
| `search` / `uso_filtro` | Búsqueda o filtro en el catálogo |
| `envio_formulario` | Formulario de contacto enviado |
| `leer_articulo` / `articulo_a_experiencia` | Lectura de un artículo y clic hacia una experiencia |
| `compartir` | Botones de compartir |

## Instalación local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm run build
php artisan serve
```

El seeder crea las categorías, las 10 experiencias del catálogo inicial (precios de referencia), el artículo de Izamal publicado, cinco artículos en borrador y las páginas legales con texto pendiente. Si `ADMIN_EMAIL` y `ADMIN_PASSWORD` no están en el `.env`, crea `admin@elguiadeexperiencias.com` con una contraseña aleatoria que se muestra en la consola.

Pruebas: `php artisan test`.

## Publicación en cPanel

1. Clonar el repositorio fuera de `public_html` (por ejemplo, en `~/gde`).
2. Apuntar el dominio a `~/gde/public`. Si el hosting no permite cambiar la raíz, reemplazar `public_html` por un enlace simbólico: `ln -s ~/gde/public ~/public_html`.
3. Crear la base de datos MySQL y su usuario en cPanel.
4. En `~/gde`:
   ```bash
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   ```
5. Editar `.env`:
   - `APP_ENV=production`, `APP_DEBUG=false` y `APP_URL=https://dominio`.
   - `DB_CONNECTION=mysql` y los datos de la base.
   - `MAIL_*` con la cuenta SMTP del dominio (para los avisos del formulario).
   - `ADMIN_EMAIL` y `ADMIN_PASSWORD`.
6. Cargar datos y optimizar:
   ```bash
   php artisan migrate --seed --force
   php artisan optimize
   ```
7. Dar permisos de escritura a `storage`, `bootstrap/cache` y `public/uploads`.

Para actualizar después: `git pull`, `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` y `php artisan optimize`.

Las publicaciones programadas del blog no necesitan cron: el sitio las muestra en cuanto llega su fecha.

## Antes de publicar

- Número oficial de WhatsApp, correo y redes en Ajustes.
- Validar precios, inclusiones, duración y restricciones de cada experiencia con el cliente.
- Reemplazar las fotos de referencia (`public/img/muestra`, tomadas de Unsplash) por fotos reales de cada experiencia.
- Escribir el aviso de privacidad, los términos y las políticas de reservación, y revisarlos con un abogado.
- ID de Google Analytics 4 y verificación de Search Console; enviar `/sitemap.xml` a Search Console.

## Preparado para crecer

- Inglés: las experiencias y artículos usan campos estructurados; agregar traducciones implica sumar columnas o una tabla de traducciones y un prefijo `/en`.
- Pagos y motor de reservas: la ficha ya separa precio, unidad, moneda y variantes, que es lo que necesitaría un cobro en línea.
