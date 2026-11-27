<article class="plan-card" data-plan-color="<?= View::escape($plan['color']) ?>">
    <h2><a class="plan-card-link" href="/plans/<?= (int) $plan['id'] ?>"><?= View::escape($plan['title']) ?></a></h2>
    <?php if ($plan['description'] !== null): ?>
        <p class="plan-description"><?= View::escape($plan['description']) ?></p>
    <?php endif; ?>
    <?php require __DIR__ . '/progress.php'; ?>
    <div class="plan-meta">
        <span><?= View::escape($plan['due_date'] ?? 'Без срока') ?></span>
        <span data-priority="<?= (int) $plan['priority'] ?>"><?= View::escape(PlanService::PRIORITIES[$plan['priority']] ?? 'Без приоритета') ?></span>
    </div>
    <details class="card-menu">
        <summary aria-label="Действия с планом">⋯</summary>
        <div class="plan-actions">
            <a href="/plans/<?= (int) $plan['id'] ?>/edit">Редактировать</a>
            <form method="post" action="/plans/<?= (int) $plan['id'] ?>/delete"
                  data-confirm-delete="Удалить план? Связанные с ним задачи тоже будут удалены.">
                <input type="hidden" name="csrf_token" value="<?= View::escape($data['csrf']) ?>">
                <button type="submit">Удалить</button>
            </form>
        </div>
    </details>
</article>
