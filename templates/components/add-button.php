<div class="add-button">
    <?php if (isset($data['plan'])): ?>
        <a href="/plans/<?= (int) $data['plan']['id'] ?>/tasks/new" aria-label="Создать задачу плана">+</a>
    <?php else: ?>
        <details>
            <summary aria-label="Создать план или задачу">+</summary>
            <div class="add-menu">
                <a href="/plans/new">Создать план</a>
                <a href="/tasks/new">Создать свободную задачу</a>
            </div>
        </details>
    <?php endif; ?>
</div>
