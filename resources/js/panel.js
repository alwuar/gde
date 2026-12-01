// El guía de experiencias · panel
import '../css/panel.css';
import 'trix';

const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const token = document.querySelector('meta[name="csrf-token"]')?.content;

// Menú del panel en teléfono
document.querySelector('[data-menu-panel]')?.addEventListener('click', (e) => {
    const lateral = document.querySelector('.lateral');
    const abierto = lateral.classList.toggle('abierto');
    e.currentTarget.setAttribute('aria-expanded', abierto);
});

// Confirmar acciones destructivas
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset.confirmar;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

// Contador de caracteres para campos con límite recomendado (SEO)
$$('[data-contar]').forEach((campo) => {
    const max = Number(campo.dataset.contar);
    const salida = document.createElement('span');
    salida.className = 'contador-chars';
    campo.insertAdjacentElement('afterend', salida);
    const pintar = () => {
        const n = campo.value.length;
        salida.textContent = `${n} de ${max} recomendados`;
        salida.style.color = n > max ? '#8A3B2E' : '';
    };
    campo.addEventListener('input', pintar);
    pintar();
});

// Vista previa en Google
const serp = document.querySelector('[data-serp]');
if (serp) {
    const titulo = serp.querySelector('.serp__titulo');
    const desc = serp.querySelector('.serp__desc');
    const fuentes = {
        titulo: () => document.querySelector('[name="seo_titulo"]')?.value || document.querySelector('[name="nombre"], [name="titulo"]')?.value || '',
        desc: () => document.querySelector('[name="seo_descripcion"]')?.value || document.querySelector('[name="descripcion_corta"], [name="resumen"]')?.value || '',
    };
    const pintar = () => {
        titulo.textContent = `${fuentes.titulo()} · El guía de experiencias`;
        desc.textContent = fuentes.desc().slice(0, 160);
    };
    $$('[name="seo_titulo"], [name="seo_descripcion"], [name="nombre"], [name="titulo"], [name="descripcion_corta"], [name="resumen"]').forEach((c) => c.addEventListener('input', pintar));
    pintar();
}

// Vista previa de fotos antes de subir
$$('input[type="file"][data-previa]').forEach((input) => {
    input.addEventListener('change', () => {
        const destino = document.querySelector(input.dataset.previa);
        const archivo = input.files?.[0];
        if (destino && archivo) {
            destino.src = URL.createObjectURL(archivo);
            destino.hidden = false;
        }
    });
});

// Avisar si se sale con cambios sin guardar
$$('form[data-cambios]').forEach((form) => {
    let sucio = false;
    form.addEventListener('input', () => { sucio = true; });
    form.addEventListener('change', () => { sucio = true; });
    form.addEventListener('trix-change', () => { sucio = true; });
    form.addEventListener('submit', () => { sucio = false; });
    window.addEventListener('beforeunload', (e) => { if (sucio) { e.preventDefault(); e.returnValue = ''; } });
});

// Editor: subir imágenes al arrastrarlas o pegarlas; solo imágenes.
document.addEventListener('trix-file-accept', (e) => {
    if (!e.file.type.startsWith('image/')) {
        e.preventDefault();
        window.alert('Solo se pueden agregar imágenes.');
    }
});
document.addEventListener('trix-attachment-add', async (e) => {
    const adjunto = e.attachment;
    if (!adjunto.file) return;
    const datos = new FormData();
    datos.append('imagen', adjunto.file);
    try {
        const r = await fetch(document.body.dataset.subirImagen, { method: 'POST', body: datos, headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json' } });
        if (!r.ok) throw new Error();
        const { url } = await r.json();
        adjunto.setAttributes({ url, href: url });
    } catch {
        adjunto.remove();
        window.alert('No se pudo subir la imagen. Revisa que pese menos de 12 MB.');
    }
});
