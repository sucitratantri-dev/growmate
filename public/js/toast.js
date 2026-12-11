
document.addEventListener('DOMContentLoaded', () => {
    // Toasts are dismissible and disappear automatically
    document.querySelectorAll('.toast').forEach(el => {
        const closeButton = el.querySelector('[data-toast-close]');

        closeButton?.addEventListener('click', () => {
            el.remove();
        });

        window.setTimeout(() => {
            el.classList.add('toast-out');

            window.setTimeout(() => {
                el.remove();
            }, 400);
        }, 4800);
    });
});
