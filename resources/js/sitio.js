// El guía de experiencias · comportamiento del sitio público
import '../css/sitio.css';

const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];

// Analítica: los eventos se mandan a GA4 solo si está configurado (gtag existe).
export function evento(nombre, params = {}) {
    if (typeof window.gtag === 'function') window.gtag('event', nombre, params);
}
window.gdeEvento = evento;

document.addEventListener('click', (e) => {
    const el = e.target.closest('[data-evento]');
    if (!el) return;
    evento(el.dataset.evento, { etiqueta: el.dataset.etiqueta || el.textContent.trim().slice(0, 80) });
});

// Eventos que la página pide al cargar (ver ficha, formulario enviado…).
(window.gdeEventos || []).forEach(([n, p]) => evento(n, p));

// Menú en teléfono
const botonMenu = $('[data-menu]');
const menu = $('#menu-movil');
botonMenu?.addEventListener('click', () => {
    const abierto = menu.classList.toggle('abierto');
    botonMenu.setAttribute('aria-expanded', abierto);
    document.body.style.overflow = abierto ? 'hidden' : '';
});

// Filtros del catálogo: se aplican al cambiar; en teléfono viven en una hoja inferior.
const filtros = $('#filtros');
if (filtros) {
    const form = filtros.closest('form');
    let velo;
    const cerrar = () => { filtros.classList.remove('abierto'); velo?.remove(); document.body.style.overflow = ''; };
    $$('[data-abrir-filtros]').forEach((b) => b.addEventListener('click', () => {
        filtros.classList.add('abierto');
        velo = Object.assign(document.createElement('div'), { className: 'velo' });
        velo.addEventListener('click', cerrar);
        document.body.append(velo);
        document.body.style.overflow = 'hidden';
    }));
    $$('[data-cerrar-filtros]').forEach((b) => b.addEventListener('click', cerrar));
    const enTelefono = () => window.matchMedia('(max-width: 760px)').matches;
    form.addEventListener('change', (e) => {
        if (e.target.name === 'orden' || !enTelefono()) {
            evento('uso_filtro', { filtro: e.target.name, valor: e.target.value });
            form.requestSubmit();
        }
    });
    form.addEventListener('submit', () => {
        const q = form.querySelector('[name="q"]')?.value;
        if (q) evento('search', { search_term: q });
    });
}

// Visor de fotos de la ficha
const visor = $('#visor');
if (visor) {
    const fotos = $$('[data-foto]').map((b) => ({ src: b.dataset.foto, alt: b.dataset.alt || '' }));
    const img = $('.visor__img', visor);
    let i = 0;
    const mostrar = (n) => { i = (n + fotos.length) % fotos.length; img.src = fotos[i].src; img.alt = fotos[i].alt; };
    $$('[data-foto]').forEach((b, n) => b.addEventListener('click', () => { mostrar(n); visor.showModal(); }));
    $('.visor__cerrar', visor).addEventListener('click', () => visor.close());
    $('.visor__ant', visor).addEventListener('click', () => mostrar(i - 1));
    $('.visor__sig', visor).addEventListener('click', () => mostrar(i + 1));
    visor.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') mostrar(i - 1);
        if (e.key === 'ArrowRight') mostrar(i + 1);
    });
}

// Compartir: menú nativo del teléfono o copiar el enlace
$$('[data-compartir]').forEach((b) => b.addEventListener('click', async () => {
    const datos = { title: document.title, url: location.href };
    evento('compartir', { metodo: navigator.share ? 'nativo' : 'copiar' });
    if (navigator.share) {
        try { await navigator.share(datos); } catch { /* cancelado */ }
        return;
    }
    await navigator.clipboard?.writeText(location.href);
    const texto = b.getAttribute('aria-label');
    b.setAttribute('aria-label', 'Enlace copiado');
    b.dataset.copiado = '1';
    setTimeout(() => { b.setAttribute('aria-label', texto); delete b.dataset.copiado; }, 2000);
}));

// Aparición suave de bloques al hacer scroll
if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entradas) => entradas.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -10% 0px' });
    $$('.aparece').forEach((el) => io.observe(el));
} else {
    $$('.aparece').forEach((el) => el.classList.add('visible'));
}

// Aviso de cookies con Consent Mode v2: sin aceptar, GA4 no guarda cookies.
const aviso = $('#cookies');
if (aviso) {
    let guardado = null;
    try { guardado = localStorage.getItem('gde_cookies'); } catch { /* sin almacenamiento */ }
    const aplicar = (v) => {
        if (typeof window.gtag === 'function') {
            window.gtag('consent', 'update', { analytics_storage: v === 'si' ? 'granted' : 'denied' });
        }
    };
    if (guardado) aplicar(guardado); else aviso.hidden = false;
    $$('[data-cookies]', aviso).forEach((b) => b.addEventListener('click', () => {
        const v = b.dataset.cookies;
        try { localStorage.setItem('gde_cookies', v); } catch { /* sin almacenamiento */ }
        aplicar(v);
        aviso.hidden = true;
    }));
}
