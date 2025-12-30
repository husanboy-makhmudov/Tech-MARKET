document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('favorite-btn')) return;

    e.preventDefault();

    const btn = e.target;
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

            // 🔁 BUTTON ALMASHTIRISH
            if (action === 'add') {
                btn.innerText = '❤️ Olib tashlash';
                btn.classList.remove('btn-outline-danger');
                btn.classList.add('btn-danger');
                btn.dataset.action = 'remove';

                showFavoriteToast('🤍 Sevimlilarga qo‘shildi');
            } else {
                btn.innerText = '🤍 Sevimlilarga qo‘shish';
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-danger');
                btn.dataset.action = 'add';

                showFavoriteToast('❤️ Sevimlilardan olib tashlandi');
            }

            // ❤️ BADGE YANGILASH
            const badge = document.getElementById('favorite-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.innerText = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        })
        .catch(() => alert('Xatolik yuz berdi'));
});
