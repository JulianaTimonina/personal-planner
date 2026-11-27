<?php if ($data['tasks'] === []): ?>
    <p>Задач пока нет.</p>
<?php else: ?>
    <ul class="task-list">
        <?php foreach ($data['tasks'] as $task): ?>
            <li>
                <strong><?= View::escape($task['title']) ?></strong>
                <span><?= $task['is_completed'] ? 'Выполнена' : 'Не выполнена' ?></span>
                <?php if ($task['due_date'] !== null): ?>
                    <span>Срок: <?= View::escape($task['due_date']) ?></span>
                <?php endif; ?>
                <?php if ($task['priority'] !== null): ?>
                    <span>Приоритет: <?= View::escape(PlanService::PRIORITIES[$task['priority']]) ?></span>
                <?php endif; ?>
                <div class="plan-actions">
                    <a href="/tasks/<?= (int) $task['id'] ?>/edit">Редактировать</a>
                    <form method="post" action="/tasks/<?= (int) $task['id'] ?>/delete" data-confirm-delete="Удалить задачу?">
                        <input type="hidden" name="csrf_token" value="<?= View::escape($data['csrf']) ?>">
                        <button type="submit">Удалить</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
