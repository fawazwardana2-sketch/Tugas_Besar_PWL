import '@fontsource-variable/inter/index.css';

document.querySelectorAll('.theme-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const night = document.documentElement.classList.toggle('night');
        localStorage.theme = night ? 'night' : 'day';
    });
});

document.addEventListener('submit', event => {
    if (event.defaultPrevented) return;
    if (event.target.getAttribute('aria-busy')) return event.preventDefault();
    event.target.setAttribute('aria-busy', 'true');
});
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[aria-busy]').forEach(form => form.removeAttribute('aria-busy'));
});

const qr = document.querySelector('[data-qr]');
if (qr) import('qrcode').then(({default: QRCode}) => QRCode.toCanvas(qr, qr.dataset.qr, {width: 112}));

// Dialog bawaan browser menjaga fokus di dalam dialog dan mendukung tombol Escape.
document.querySelectorAll('[data-loan-dialog]').forEach(button => {
    const dialog = document.getElementById(button.dataset.loanDialog);
    const form = dialog.querySelector('form');
    const reason = form.elements.alasan;

    button.addEventListener('click', () => {
        form.reset();
        reason?.setCustomValidity('');
        dialog.showModal();
    });
    dialog.querySelector('[data-close-loan]').addEventListener('click', () => dialog.close());
    reason?.addEventListener('input', () => {
        reason.setCustomValidity(reason.value.trim() ? '' : 'Tuliskan alasan terlebih dahulu.');
    });
});
