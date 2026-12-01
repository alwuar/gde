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

// ===== Barra flotante: luz que se desliza, texto que se descifra, menú de experiencias,
// menú en celular, avance de la página, hora de Mérida y buscador con la tecla /. =====
const reducir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const limitar = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const SIGNOS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789/<>_#';
const descifrar = (el, dur = 450) => {
    if (reducir) return;
    if (el._gxAnim) cancelAnimationFrame(el._gxAnim);
    const original = el._gxTexto ??= el.textContent;
    const t0 = performance.now();
    let ultimo = 0;
    const paso = (t) => {
        const p = limitar((t - t0) / dur);
        if (t - ultimo > 45 || p === 1) {
            ultimo = t;
            const quedan = Math.floor(original.length * p);
            el.textContent = p === 1 ? original : [...original].map((c, k) => (k < quedan || c === ' ') ? c : SIGNOS[Math.floor(Math.random() * SIGNOS.length)]).join('');
        }
        if (p < 1) el._gxAnim = requestAnimationFrame(paso);
    };
    el._gxAnim = requestAnimationFrame(paso);
};

const cab = $('[data-cab]');
if (cab) {
    // Hora de Mérida
    const relojes = $$('[data-reloj]');
    const tic = () => {
        let h = '';
        try { h = new Date().toLocaleTimeString('es-MX', { timeZone: 'America/Merida', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }); } catch { /* sin zona */ }
        relojes.forEach((r) => { r.textContent = h; });
    };
    tic();
    setInterval(tic, 1000);

    // Menú: luz, texto que se descifra y menú de experiencias
    const menu = $('[data-menu]', cab);
    const mega = $('[data-mega]', cab);
    const disparador = menu?.querySelector('[data-menu-item="0"]');
    const abrirMega = (si) => {
        mega?.classList.toggle('gx-abierto', si);
        disparador?.setAttribute('aria-expanded', si ? 'true' : 'false');
    };
    const apagar = () => { menu?.classList.remove('gx-con-luz'); abrirMega(false); };
    $$('[data-menu-item]', menu || cab).forEach((a) => {
        const k = Number(a.dataset.menuItem);
        const texto = a.querySelector('[data-descifra]');
        const encender = () => {
            menu.style.setProperty('--luz', (k * 100) + '%');
            menu.classList.add('gx-con-luz');
            if (texto && !a._gxK) { a._gxK = true; descifrar(texto); }
            abrirMega(k === 0);
        };
        a.addEventListener('mouseenter', encender);
        a.addEventListener('focus', encender);
        a.addEventListener('mouseleave', () => { a._gxK = false; });
        a.addEventListener('blur', () => { a._gxK = false; });
    });
    let cierre = null;
    const cerrarLuego = () => { cierre = setTimeout(apagar, 180); };
    cab.addEventListener('mouseleave', cerrarLuego);
    cab.addEventListener('mouseenter', () => clearTimeout(cierre));
    cab.addEventListener('focusout', (e) => { if (!cab.contains(e.relatedTarget)) apagar(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && mega?.classList.contains('gx-abierto')) { abrirMega(false); disparador?.focus(); } });

    // Menú en celular
    const hamb = $('[data-movil-abrir]', cab);
    const movil = $('[data-movil]', cab);
    const abrirMovil = (si) => {
        movil?.classList.toggle('gx-abierto', si);
        hamb?.setAttribute('aria-expanded', si ? 'true' : 'false');
        hamb?.setAttribute('aria-label', si ? 'Cerrar menú' : 'Abrir menú');
    };
    hamb?.addEventListener('click', () => abrirMovil(!movil.classList.contains('gx-abierto')));
    $$('a', cab).forEach((a) => a.addEventListener('click', () => { abrirMega(false); abrirMovil(false); }));

    // Avance de la página
    const avance = $('[data-avance]', cab);
    const medir = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        avance?.style.setProperty('--avance', limitar(window.scrollY / Math.max(1, max)).toFixed(4));
    };
    medir();
    window.addEventListener('scroll', medir, { passive: true });
    window.addEventListener('resize', medir);
}

// Buscador rápido (tecla /)
const paleta = $('[data-paleta]');
if (paleta) {
    const q = $('[data-paleta-q]', paleta);
    const ops = $$('[data-paleta-op]', paleta);
    const nada = $('[data-paleta-nada]', paleta);
    let sel = 0;
    let antes = null;
    const visibles = () => ops.filter((o) => !o.hidden);
    const marcar = () => visibles().forEach((o, i) => { o.classList.toggle('gx-on', i === sel); if (i === sel) o.scrollIntoView({ block: 'nearest' }); });
    const normal = (t) => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').trim();
    const filtrar = () => {
        const t = normal(q.value);
        ops.forEach((o) => { o.hidden = !!t && !o.dataset.texto.includes(t); o.classList.remove('gx-on'); });
        nada.hidden = visibles().length > 0;
        sel = 0;
        marcar();
    };
    const abrir = () => { antes = document.activeElement; paleta.hidden = false; q.value = ''; filtrar(); setTimeout(() => q.focus(), 10); evento('abrir_buscador'); };
    const cerrar = () => { paleta.hidden = true; antes?.focus?.({ preventScroll: true }); };
    $$('[data-paleta-abrir]').forEach((b) => b.addEventListener('click', abrir));
    document.addEventListener('keydown', (e) => {
        const escribiendo = e.target.closest?.('input, textarea, select, [contenteditable="true"]');
        if (e.key === '/' && !escribiendo && paleta.hidden) { e.preventDefault(); abrir(); }
    });
    q.addEventListener('input', filtrar);
    q.addEventListener('keydown', (e) => {
        const lista = visibles();
        if (e.key === 'Escape') { e.preventDefault(); cerrar(); }
        else if (e.key === 'ArrowDown') { e.preventDefault(); sel = Math.min(lista.length - 1, sel + 1); marcar(); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); sel = Math.max(0, sel - 1); marcar(); }
        else if (e.key === 'Enter' && lista[sel]) { e.preventDefault(); evento('search', { search_term: q.value }); lista[sel].click(); }
    });
    paleta.addEventListener('click', (e) => { if (e.target === paleta) cerrar(); });
}
