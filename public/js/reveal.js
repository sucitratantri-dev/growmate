
document.addEventListener('DOMContentLoaded', () => {
    const reveal = [...document.querySelectorAll('.reveal')];

    // Reveal-on-scroll motion with a graceful fallback
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(
            entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -35px 0px'
            }
        );

        reveal.forEach((el, i) => {
            el.style.transitionDelay = (i % 4) * 70 + 'ms';
            io.observe(el);
        });

    } else {
        reveal.forEach(el => {
            el.classList.add('is-visible');
        });
    }
});
