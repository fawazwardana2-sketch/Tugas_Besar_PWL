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
