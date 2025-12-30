document.addEventListener('click', function (e) {
    if (!e.target.classList.contains('remove-favorite-btn')) return;

    e.preventDefault();

    const id = e.target.dataset.id;

    fetch('/favorite/remove-ajax?id=' + id)
        .then(res => res.json())
        .then(data => {
            if (!data.success) return;

            // 🧹 CARD O‘CHIRISH
            const card = document.getElementById('favorite-card-' + id);
            if (card) card.remove();

            // ❤️ BADGE
            const badge = document.getElementById('favorite-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.innerText = data.count;
                } else {
                    badge.style.display = 'none';
                }
            }

            showFavoriteToast('❤️ Sevimlilardan olib tashlandi');

            // 🔁 BO‘SH QOLSA
            if (document.querySelectorAll('#favorite-list > div').length === 0) {
                document.getElementById('favorite-list').innerHTML =
                    '<div class="alert alert-info">Hozircha sevimli mahsulot yo‘q</div>';
            }
        });
});
