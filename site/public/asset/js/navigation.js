document.getElementById('logo-accueil').addEventListener('click', function() {
    window.location.href = '/accueil.php';
});

document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('hamburgerBtn');
    const menu = document.getElementById('menuDropdown');
    if (!btn || !menu) return;
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        menu.classList.toggle('open');
        const isOpen = menu.classList.contains('open');
        menu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    });
    document.addEventListener('click', (e) => {
        if (!menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.remove('open');
            menu.setAttribute('aria-hidden', 'true');
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            menu.classList.remove('open');
            menu.setAttribute('aria-hidden', 'true');
        }
    });
});