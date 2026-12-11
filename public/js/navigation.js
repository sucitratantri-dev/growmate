
document.addEventListener('DOMContentLoaded', () => {
    // Inisialisasi Lucide Icons
    if (window.lucide) {
        window.lucide.createIcons();
    }

    // Toggle navigasi mobile
    const toggle = document.querySelector('[data-menu-toggle]');
    const nav = document.querySelector('[data-mobile-nav]');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('is-open');

            toggle.setAttribute(
                'aria-expanded',
                open ? 'true' : 'false'
            );

            toggle.innerHTML = open
                ? '<i data-lucide="x"></i>'
                : '<i data-lucide="menu"></i>';

            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    }
});
