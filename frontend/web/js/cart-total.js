document.addEventListener('click', function (e) {

    /* ➕ PLUS */
    if (e.target.classList.contains('qty-plus')) {
        updateQty(e.target.dataset.id, 'plus');
    }

    /* ➖ MINUS */
    if (e.target.classList.contains('qty-minus')) {
        updateQty(e.target.dataset.id, 'minus');
    }

});

function updateQty(id, type) {
    const url =
        type === 'plus'
            ? '/cart/plus-ajax?id=' + id
            : '/cart/minus-ajax?id=' + id;

    fetch(url)
        .then(res => res.json())
        .then(data => {
            if (!data.success) return;

            // ❌ ROW O‘CHSA
            if (data.removed) {
                const row = document.getElementById('cart-row-' + id);
                if (row) row.remove();
            } else {
                // 🔢 QTY
                const qtyEl = document.getElementById('qty-' + id);
                if (qtyEl) qtyEl.innerText = data.qty;

                // 💰 ITEM JAMISI
                const row = document.getElementById('cart-row-' + id);
                if (row) {
                    const price = parseFloat(row.dataset.price);
                    const itemTotalEl = document.getElementById('item-total-' + id);
                    if (itemTotalEl) {
                        itemTotalEl.innerText = price * data.qty;
                    }
                }
            }

            // 💰 UMUMIY JAMI
            const totalEl = document.getElementById('cart-total');
            if (totalEl) totalEl.innerText = data.total + ' so‘m';

            // 🛒 BADGE
            const badge = document.getElementById('cart-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.innerText = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }

            // 🧹 AGAR BO‘SH QOLSA
            if (document.querySelectorAll('tbody tr').length === 0) {
                location.reload();
            }
        });
}
