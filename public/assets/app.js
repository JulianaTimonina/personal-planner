document.addEventListener('submit', (event) => {
    if (event.target.matches('[data-confirm-delete]')
        && !window.confirm(event.target.dataset.confirmDelete)) {
        event.preventDefault();
    }
});
