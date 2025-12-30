document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('add-to-cart-btn')) return;

    e.preventDefault();

    const productId = e.target.dataset.id;

    fetch('/cart/add-ajax?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                alert(data.message);
                return;
            }

            // 🟢 BADGE
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.innerText = data.count;
                badge.style.display = 'inline-block';
            }

            // 🔔 TOAST
            showToast(data.message);
        })
        .catch(err => {
            console.error(err);
            alert('Xatolik yuz berdi');
        });
});

function showToast(message) {
    const toastEl = document.getElementById('cart-toast');
    const toastBody = document.getElementById('cart-toast-body');

    if (!toastEl || !toastBody) return;

    toastBody.innerText = message;
    const toast = new bootstrap.Toast(toastEl);
    toast.show();
}







