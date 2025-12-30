function showFavoriteToast(message) {
    const toastEl = document.getElementById('favorite-toast');
    const toastBody = document.getElementById('favorite-toast-body');

    if (!toastEl || !toastBody) return;

    toastBody.innerText = message;

    const toast = new bootstrap.Toast(toastEl, {
        delay: 2000
    });
    toast.show();
}
