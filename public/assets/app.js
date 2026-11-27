document.addEventListener('submit', (event) => {
    if (event.target.matches('[data-confirm-delete]')
        && !window.confirm(event.target.dataset.confirmDelete)) {
        event.preventDefault();
    }
});

document.addEventListener('change', async (event) => {
    const checkbox = event.target;
    if (!checkbox.matches('[data-task-completion]')) {
        return;
    }

    const confirmed = checkbox.dataset.savedCompletion === 'true';
    const next = checkbox.checked;
    const checkboxes = document.querySelectorAll('[data-task-completion]:enabled');
    const error = checkbox.closest('li').querySelector('[data-completion-error]');
    error.textContent = '';
    checkboxes.forEach((input) => { input.disabled = true; });

    try {
        const response = await fetch(`/api/tasks/${checkbox.dataset.taskCompletion}/completion`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': checkbox.dataset.csrf,
            },
            body: JSON.stringify({is_completed: next}),
        });
        const result = await response.json();
        if (!response.ok) {
            error.textContent = result.error || 'Не удалось сохранить отметку.';
            checkbox.checked = confirmed;
            return;
        }

        checkbox.checked = result.is_completed;
        checkbox.dataset.savedCompletion = String(result.is_completed);
        if (result.plan !== null) {
            updatePlanProgress(result.plan);
        }
    } catch {
        checkbox.checked = confirmed;
        error.textContent = 'Не удалось сохранить отметку. Попробуй ещё раз.';
    } finally {
        checkboxes.forEach((input) => { input.disabled = false; });
    }
});

function updatePlanProgress(plan) {
    document.querySelectorAll(`[data-plan-progress="${plan.id}"]`).forEach((block) => {
        block.querySelector('[data-progress-text]').textContent = `${plan.percent}% · ${plan.status}`;
        const bar = block.querySelector('[role="progressbar"]');
        bar.setAttribute('aria-valuenow', plan.percent);
        bar.firstElementChild.style.width = `${plan.percent}%`;
    });
}
