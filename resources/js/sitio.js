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
/* Animaciones de todo el sitio: títulos palabra por palabra, bloques que suben escalonados, fotos que se descubren y
   números que cuentan. Todo se marca desde aquí para que sin JavaScript (o con «reducir movimiento») el sitio se vea completo. */
const conMovimiento = 'IntersectionObserver' in window && matchMedia('(prefers-reduced-motion: no-preference)').matches;
const fuera = '.hero, .filtros, .boton-filtrar, .gx-cab, .gx-menu, .apartar, .visor, .cookies, .wa-flotante, .barra-reserva, [hidden]';
if (conMovimiento) {
    const io = new IntersectionObserver((entradas) => entradas.forEach((en) => {
        if (! en.isIntersecting) return;
        const el = en.target;
        io.unobserve(el);
        if (el.classList.contains('t-anim') || el.classList.contains('aparece')) el.classList.add('visible');
        if (el.classList.contains('a-espera')) { el.classList.replace('a-espera', 'a-entra'); el.addEventListener('transitionend', () => { el.classList.remove('a-entra'); el.style.removeProperty('--d'); }, { once: true }); }
        if (el.classList.contains('f-espera')) { el.classList.replace('f-espera', 'f-entra'); el.addEventListener('animationend', () => el.classList.remove('f-entra'), { once: true }); }
        if (el.dataset.cuenta) contar(el);
    }), { rootMargin: '0px 0px -8% 0px' });
    const libre = (el) => ! el.closest(fuera) && ! el.dataset.anim && (el.dataset.anim = '1');

    // Títulos (solo texto): cada palabra en su máscara
    $$('main h1, main .t-1, main .t-2, main .t-3, main .contacto__grande, .pie__titulo').filter(libre).forEach((t) => {
        if (t.children.length) { t.classList.add('a-espera'); io.observe(t); return; }
        const palabras = t.textContent.trim().split(/\s+/);
        t.textContent = '';
        palabras.forEach((p, i) => {
            const m = document.createElement('span'); m.className = 'palabra';
            const s = document.createElement('span'); s.textContent = p; s.style.setProperty('--w', i);
            m.append(s); t.append(m, ' ');
        });
        t.setAttribute('aria-label', palabras.join(' '));
        t.classList.remove('aparece');
        t.classList.add('t-anim');
        io.observe(t);
    });

    // Fotos de contenido (no íconos ni la foto del hero)
    $$('main img, .pie img').filter((img) => ! img.closest(fuera) && (img.width || 0) >= 80 && ! img.closest('.gx-marca')).filter(libre).forEach((img, i, todas) => {
        const rej = img.closest('.rejilla, .categorias, .destacadas, .articulos, .galeria, .listas');
        img.style.setProperty('--d', rej ? [...rej.children].findIndex((c) => c.contains(img)) % 4 : 0);
        img.classList.add('f-espera'); io.observe(img);
    });

    // Rejillas: sus hijos entran escalonados
    $$('main .rejilla, main .categorias, main .destacadas, main .articulos, main .pasos, main .datos, main .nosotros__datos, main .listas, main .galeria, .pie__rejilla').forEach((rej) => {
        if (rej.closest(fuera)) return;
        [...rej.children].filter(libre).forEach((c, i) => { c.style.setProperty('--d', i % 4); c.classList.add('a-espera'); io.observe(c); });
    });

    // Lo demás del contenido: etiquetas, entradillas, botones, párrafos del blog, cajas
    $$('main .etiqueta, main .entradilla, main .encabezado > *, main .cabecera > *, main .prosa > *, main .boton, main .caja, main .franja__interior > *, main .reserva, main .formulario, main .pastillas, main .meta, main .miga, .pie__rejilla ~ *')
        .filter(libre).forEach((el) => { el.classList.add('a-espera'); io.observe(el); });

    // Números que cuentan (500+, 12, 98 %…)
    $$('.dato__numero').forEach((n) => { const m = n.textContent.trim().match(/^(\D*)(\d[\d,]*)(.*)$/); if (m) { n.dataset.cuenta = n.textContent.trim(); io.observe(n); } });

    $$('.aparece').forEach((el) => io.observe(el));
} else {
    $$('.aparece').forEach((el) => el.classList.add('visible'));
}

function contar(n) {
    const [, antes, num, despues] = n.dataset.cuenta.match(/^(\D*)(\d[\d,]*)(.*)$/);
    const fin = Number(num.replace(/,/g, '')), t0 = performance.now(), dura = 1400;
    const paso = (t) => {
        const p = Math.min(1, (t - t0) / dura), e = 1 - Math.pow(1 - p, 3);
        n.textContent = antes + Math.round(fin * e).toLocaleString('es-MX') + despues;
        if (p < 1) requestAnimationFrame(paso); else n.textContent = n.dataset.cuenta;
    };
    requestAnimationFrame(paso);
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

/* Apartar con Nerby: calendario de la experiencia, personas y cuenta del apartado. Sin pre-reservas, se queda WhatsApp */
const apartar = $('[data-apartar]');
if (apartar) {
    const MESES = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    const reserva = apartar.closest('.reserva');
    const meses = new Map();
    const hoy = new Date();
    const mesHoy = `${hoy.getFullYear()}-${String(hoy.getMonth() + 1).padStart(2, '0')}`;
    let exp = null, mes = null, fecha = $('[data-ap-fecha]', apartar).value || null;
    const dinero = (n) => '$' + Number(n).toLocaleString('es-MX', { minimumFractionDigits: n % 1 ? 2 : 0, maximumFractionDigits: 2 });
    const mover = (m, n) => { const [a, b] = m.split('-').map(Number); const d = new Date(a, b - 1 + n, 1); return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`; };
    const error = (t) => { const p = $('[data-ap-error]', apartar); p.textContent = t || ''; p.hidden = ! t; };

    const traer = async (m) => {
        if (meses.has(m)) return meses.get(m);
        const r = await fetch(apartar.dataset.calendario + (m ? '?mes=' + m : ''), { headers: { Accept: 'application/json' } });
        if (! r.ok) throw new Error('sin calendario');
        const j = await r.json();
        meses.set(j.mes, j);
        return j;
    };

    const cuenta = () => {
        if (! exp) return;
        const v = $('[data-ap-variante]', apartar);
        const variante = v && exp.variantes.find((x) => x.nombre === v.value);
        const base = variante ? Number(variante.precio) : Number(exp.precio);
        const personas = Number($('[data-ap-personas]', apartar).value) || 1;
        const total = exp.unidad === 'grupo' ? base : base * personas;
        const ap = Math.round(total * exp.porcentaje) / 100;
        $('[data-ap-total]', apartar).textContent = dinero(total);
        $('[data-ap-pct]', apartar).textContent = exp.porcentaje + '%';
        $('[data-ap-apartado]', apartar).textContent = dinero(ap);
        $('[data-ap-resta]', apartar).textContent = dinero(Math.max(0, total - ap));
        $('[data-ap-boton]', apartar).textContent = 'Apartar ' + dinero(ap);
    };

    const horas = (dia) => {
        const caja = $('[data-ap-horas]', apartar);
        caja.innerHTML = '';
        caja.hidden = ! dia || ! exp.horarios.length;
        if (caja.hidden) return;
        dia.horarios.forEach((h, i) => {
            const l = document.createElement('label');
            l.className = 'hora';
            l.innerHTML = `<input type="radio" name="hora" value="${h.hora}" ${i === 0 && dia.horarios.length === 1 ? 'checked' : ''}><span>${h.hora}</span>`
                + (h.lugares !== null && h.lugares <= 5 ? `<small>${h.lugares === 1 ? 'Queda 1' : 'Quedan ' + h.lugares}</small>` : '');
            caja.append(l);
        });
    };

    const pintar = (j) => {
        mes = j.mes;
        const [a, b] = mes.split('-').map(Number);
        $('[data-cal-titulo]', apartar).textContent = `${MESES[b - 1]} ${a}`;
        $('[data-cal-ant]', apartar).disabled = mes <= mesHoy;
        $('[data-cal-sig]', apartar).disabled = mes >= mover(mesHoy, 11);
        const dias = $('[data-cal-dias]', apartar);
        dias.innerHTML = '';
        const hueco = (new Date(a, b - 1, 1).getDay() + 6) % 7;   // la semana empieza en lunes
        for (let i = 0; i < hueco; i++) dias.append(document.createElement('span'));
        j.dias.forEach((d) => {
            const bt = document.createElement('button');
            bt.type = 'button';
            bt.textContent = Number(d.fecha.slice(8));
            bt.className = 'cal__dia cal__dia--' + d.estado + (d.fecha === fecha ? ' es-elegido' : '');
            bt.disabled = d.estado !== 'libre';
            bt.setAttribute('aria-label', d.fecha + ({ libre: '', lleno: ', lleno', cerrado: ', sin salida', pasado: '' }[d.estado] || ''));
            bt.setAttribute('aria-pressed', d.fecha === fecha ? 'true' : 'false');
            bt.addEventListener('click', () => {
                fecha = d.fecha;
                $('[data-ap-fecha]', apartar).value = fecha;
                $$('.cal__dia', dias).forEach((x) => { x.classList.remove('es-elegido'); x.setAttribute('aria-pressed', 'false'); });
                bt.classList.add('es-elegido'); bt.setAttribute('aria-pressed', 'true');
                horas(d); error('');
            });
            dias.append(bt);
        });
        const elegido = j.dias.find((d) => d.fecha === fecha && d.estado === 'libre');
        if (fecha && fecha.startsWith(mes)) horas(elegido || null);
    };

    const ir = async (m) => {
        try { pintar(await traer(m)); } catch (e) { error('No pudimos cargar el calendario. Intenta de nuevo o escríbenos por WhatsApp.'); }
    };

    (async () => {
        let j;
        try { j = await traer(fecha ? fecha.slice(0, 7) : null); } catch (e) { return; }
        exp = j.experiencia;
        if (! exp.reservable) return;
        apartar.hidden = false;
        reserva.classList.add('reserva--apartar');
        $$('[data-ap-ocultar]', reserva).forEach((el) => { el.hidden = true; });
        const wa = $('[data-ap-wa]', reserva);
        wa.classList.replace('boton--selva', 'boton--borde-oscuro');
        wa.classList.remove('boton--grande');
        $('span', wa).textContent = '¿Dudas? Escríbenos';
        const barra = $('[data-ap-barra]');
        if (barra) { barra.href = '#reservar'; barra.removeAttribute('rel'); $('span', barra).textContent = 'Apartar fecha'; $('svg', barra)?.remove(); }
        $('[data-ap-horas-conf]', apartar).textContent = exp.horas_confirmar;
        const p = $('[data-ap-personas]', apartar);
        p.min = exp.min_personas; p.max = exp.max_personas;
        p.value = limitar(Number(p.value) || exp.min_personas, exp.min_personas, exp.max_personas);
        pintar(j);
        cuenta();
    })();

    $('[data-cal-ant]', apartar).addEventListener('click', () => ir(mover(mes, -1)));
    $('[data-cal-sig]', apartar).addEventListener('click', () => ir(mover(mes, 1)));
    const personas = $('[data-ap-personas]', apartar);
    const paso = (n) => { personas.value = limitar((Number(personas.value) || 1) + n, Number(personas.min) || 1, Number(personas.max) || 99); cuenta(); };
    $('[data-ap-menos]', apartar).addEventListener('click', () => paso(-1));
    $('[data-ap-mas]', apartar).addEventListener('click', () => paso(1));
    personas.addEventListener('input', cuenta);
    $('[data-ap-variante]', apartar)?.addEventListener('change', cuenta);

    apartar.addEventListener('submit', (ev) => {
        const f = new FormData(apartar);
        const falta = ! f.get('fecha') ? 'Elige una fecha en el calendario.'
            : exp && exp.horarios.length && ! f.get('hora') ? 'Elige un horario.'
            : ! String(f.get('nombre') || '').trim() ? 'Escribe tu nombre.'
            : ! /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(String(f.get('email') || '')) ? 'Escribe un correo válido.'
            : String(f.get('telefono') || '').replace(/\D/g, '').length < 10 ? 'Escribe tu WhatsApp a 10 dígitos.' : '';
        if (falta) { ev.preventDefault(); error(falta); return; }
        const bt = $('[data-ap-boton]', apartar);
        bt.disabled = true;
        bt.textContent = 'Llevándote a pagar…';
    });
}

/* Hero: «Yucatán» letra por letra; con el cursor las letras cercanas engordan (Fraunces es variable) y al bajar,
   la palabra se queda atrás y se desvanece. Nada de esto corre con «reducir movimiento». */
const heroPalabra = $('.hero .t-gigante');
if (heroPalabra && matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    const hero = heroPalabra.closest('.hero');
    const contenido = $('.hero__contenido', hero);
    const foto = $('.hero__foto', hero);
    const letras = Array.from(heroPalabra.textContent.trim()).map((ch, i) => {
        const s = document.createElement('span');
        s.className = 'letra';
        s.style.setProperty('--i', i);
        s.textContent = ch === ' ' ? ' ' : ch;
        return s;
    });
    heroPalabra.replaceChildren(...letras);
    heroPalabra.classList.add('partida');
    // Al terminar de entrar, cada letra queda lista para reaccionar al cursor
    letras.forEach((l) => l.addEventListener('animationend', () => l.classList.add('lista'), { once: true }));

    if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
        let x = null, y = null, pendiente = false;
        const pintar = () => {
            pendiente = false;
            letras.forEach((l) => {
                if (! l.classList.contains('lista')) return;
                if (x === null) { l.style.fontWeight = ''; l.style.transform = ''; return; }
                const r = l.getBoundingClientRect();
                const d = Math.hypot(x - (r.left + r.width / 2), y - (r.top + r.height / 2));
                const f = Math.max(0, 1 - d / 320);                 // 1 encima, 0 lejos
                l.style.fontWeight = String(Math.round(700 + 200 * f));   // 700 normal, hasta 900 bajo el cursor
                l.style.transform = `translateY(${(-f * 10).toFixed(1)}px)`;
            });
        };
        const pedir = () => { if (! pendiente) { pendiente = true; requestAnimationFrame(pintar); } };
        hero.addEventListener('pointermove', (e) => { x = e.clientX; y = e.clientY; pedir(); });
        hero.addEventListener('pointerleave', () => { x = null; pedir(); });
    }

    // La animación de entrada de la foto manda sobre su transform: al terminar se quita para que el parallax mande
    let fotoLista = ! foto;
    foto?.addEventListener('animationend', () => { foto.style.animation = 'none'; fotoLista = true; alBajar(); }, { once: true });

    // Al bajar: la foto va más lento (parallax) y el texto sube y se apaga
    let pendienteScroll = false;
    const alBajar = () => {
        pendienteScroll = false;
        const h = hero.offsetHeight, y = Math.min(window.scrollY, h);
        if (y >= h) return;
        const p = y / h;
        if (fotoLista && foto) foto.style.transform = `translateY(${(y * .35).toFixed(1)}px) scale(${1 + p * .06})`;
        contenido.style.transform = `translateY(${(-y * .18).toFixed(1)}px)`;
        contenido.style.opacity = String(Math.max(0, 1 - p * 1.4));
    };
    addEventListener('scroll', () => { if (! pendienteScroll) { pendienteScroll = true; requestAnimationFrame(alBajar); } }, { passive: true });
}
