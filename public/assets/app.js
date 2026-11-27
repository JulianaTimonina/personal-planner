document.addEventListener('submit', (event) => {
    if (event.target.matches('[data-confirm-delete]')
        && !window.confirm('Удалить план? Связанные с ним задачи тоже будут удалены.')) {
        event.preventDefault();
    }
});
