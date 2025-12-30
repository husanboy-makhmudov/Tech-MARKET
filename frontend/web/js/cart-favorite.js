document.addEventListener('click', function (e) {

    const btn = e.target.closest('.favorite-icon-btn');
    if (!btn) return;

    e.preventDefault();

    const productId = btn.dataset.id;
    const action = btn.dataset.action;

    const url =
        action === 'add'
            ? '/favorite/add-ajax?id=' + productId
            : '/favorite/remove-ajax?id=' + productId;

    fetch(url)
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                alert(data.message || 'Xatolik');
                return;
            }

            // ❤️ ICON ALMASHTIRISH
            if (action === 'add') {
                btn.innerText = '❤️';
                btn.classList.remove('btn-outline-danger');
                btn.classList.add('btn-danger');
                btn.dataset.action = 'remove';
                showFavoriteToast('Sevimlilarga qo‘shildi');
            } else {
                btn.innerText = '🤍';
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-danger');
                btn.dataset.action = 'add';
                showFavoriteToast('Sevimlidan olib tashlandi');
            }

            // 🔢 BADGE YANGILASH
            const badge = document.getElementById('favorite-badge');
            if (!badge) return;

            if (data.count > 0) {
                badge.innerText = data.count;
                badge.style.display = 'inline-block';
            } else {
                badge.style.display = 'none';
            }
        })
        .catch(() => alert('Xatolik yuz berdi'));
});


function showFavoriteToast(message) {
    const toastEl = document.getElementById('favorite-toast');
    const toastBody = document.getElementById('favorite-toast-body');
    if (!toastEl || !toastBody) return;

    toastBody.innerText = message;
    new bootstrap.Toast(toastEl).show();
}
