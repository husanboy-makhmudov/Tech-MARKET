document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('checkout-btn')) return;

    const isGuest = e.target.dataset.guest === '1';

    if (!isGuest) {
        // login bo‘lsa – checkout sahifaga o‘tsin
        window.location.href = '/cart/checkout';
        return;
    }

    e.preventDefault();

    // 🔔 TOAST CHIQARISH
    const toastEl = document.getElementById('auth-toast');
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
});
