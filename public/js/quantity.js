
document.addEventListener('DOMContentLoaded', () => {
    const $ = (selector, root = document) =>
        root.querySelector(selector);

    // Quantity control on product detail
    document.querySelectorAll('[data-quantity-form]').forEach(form => {
        const input = $('[data-qty-input]', form);
        const minus = $('[data-qty-minus]', form);
        const plus = $('[data-qty-plus]', form);

        if (!input) return;

        const clamp = () => {
            const min = Number(input.min || 1);
            const max = Number(input.max || 99);

            let value = Number(input.value || min);

            value = Math.max(min, Math.min(max, value));

            input.value = value;
        };

        minus?.addEventListener('click', () => {
            input.value = Number(input.value || 1) - 1;
            clamp();
        });

        plus?.addEventListener('click', () => {
            input.value = Number(input.value || 1) + 1;
            clamp();
        });

        input.addEventListener('change', clamp);

        // Sinkronisasi jumlah dengan tombol Beli Sekarang
        const buyNowInput = $('[data-buy-now-quantity]');
        const buyNowForm = $('.buy-now-form');

        if (buyNowInput && buyNowForm) {
            const syncQuantity = () => {
                clamp();
                buyNowInput.value = input.value;
            };

            input.addEventListener('input', syncQuantity);
            input.addEventListener('change', syncQuantity);
            minus?.addEventListener('click', syncQuantity);
            plus?.addEventListener('click', syncQuantity);

            buyNowForm.addEventListener('submit', syncQuantity);

            syncQuantity();
        }
    });
});