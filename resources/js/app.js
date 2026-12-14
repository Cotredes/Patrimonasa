if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}

// Nombres de archivo seguros. El cortafuegos del alojamiento (ModSecurity, regla 390700)
// responde «Forbidden» si el nombre de un archivo subido lleva = ; " u otros símbolos
// (muy habitual en descargas de bancos o webs: «recibo=123.pdf»). Se cambian por un guion
// antes de enviar. Va en fase de captura para ejecutarse antes que la subida automática.
const cleanFileName = (name) => name.replace(/["';=\\<>%&#`]+/g, '-').replace(/-{2,}/g, '-');
document.addEventListener('change', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || input.type !== 'file' || !input.files || input.files.length === 0) {
        return;
    }
    const files = Array.from(input.files);
    if (files.every((file) => cleanFileName(file.name) === file.name)) {
        return;
    }
    try {
        const transfer = new DataTransfer();
        files.forEach((file) => {
            const clean = cleanFileName(file.name);
            transfer.items.add(clean === file.name ? file : new File([file], clean, { type: file.type, lastModified: file.lastModified }));
        });
        input.files = transfer.files;
    } catch {
        // Navegador muy antiguo sin DataTransfer: se envía tal cual.
    }
}, true);

// Subida directa de fotos: al elegir archivos se envían sin pulsar Guardar.
// No se desactiva el campo de archivo: los campos desactivados no se envían
// y la subida llegaría vacía. Se evita el doble envío con una marca en el formulario.
document.addEventListener('change', (event) => {
    const input = event.target.closest('[data-auto-upload-input]');
    if (!input || !input.files || input.files.length === 0) {
        return;
    }
    const form = input.closest('form[data-auto-upload]');
    if (!form || form.dataset.uploading === '1') {
        return;
    }
    form.dataset.uploading = '1';
    const status = form.querySelector('[data-upload-status]');
    if (status) {
        status.hidden = false;
    }
    form.submit();
});

// Selector de archivos grande: enseña los nombres elegidos para que se vea que «ha cogido» el archivo.
document.addEventListener('change', (event) => {
    const input = event.target.closest('[data-file-input]');
    if (!input) {
        return;
    }
    const list = input.closest('form')?.querySelector('[data-file-list]');
    if (!list) {
        return;
    }
    const names = Array.from(input.files || []).map((file) => file.name);
    list.hidden = names.length === 0;
    list.textContent = names.length === 1 ? `✓ Elegido: ${names[0]}` : `✓ ${names.length} archivos elegidos: ${names.join(', ')}`;
});

// Resaltar la zona al arrastrar archivos encima (ordenador).
['dragenter', 'dragover'].forEach((type) => document.addEventListener(type, (event) => {
    event.target.closest?.('.file-drop')?.classList.add('is-over');
}));
['dragleave', 'drop'].forEach((type) => document.addEventListener(type, (event) => {
    event.target.closest?.('.file-drop')?.classList.remove('is-over');
}));

// Al guardar papeles: aviso de «Guardando…» y botón bloqueado para no enviar dos veces.
document.addEventListener('submit', (event) => {
    const form = event.target.closest('form[data-upload-form]');
    if (!form) {
        return;
    }
    if (form.dataset.uploading === '1') {
        event.preventDefault();
        return;
    }
    form.dataset.uploading = '1';
    const status = form.querySelector('[data-upload-status]');
    if (status) {
        status.hidden = false;
    }
    const button = form.querySelector('[data-upload-button]');
    if (button) {
        button.textContent = 'Guardando…';
        button.setAttribute('aria-disabled', 'true');
    }
});

// Botones que abren un bloque plegable (p. ej. «Añadir papel» en la ficha de un bien).
function openDetails(id) {
    const details = document.getElementById(id);
    if (details && details.tagName === 'DETAILS') {
        details.open = true;
    }
}
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-open-details]');
    if (trigger) {
        openDetails(trigger.dataset.openDetails);
    }
    // Cerrar el menú «Más» al tocar fuera de él.
    document.querySelectorAll('details[data-menu][open]').forEach((menu) => {
        if (!menu.contains(event.target)) {
            menu.open = false;
        }
    });
});
if (location.hash) {
    openDetails(location.hash.slice(1));
}
