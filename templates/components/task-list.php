<?php if ($data['tasks'] === []): ?>
    <p>Задач пока нет.</p>
<?php else: ?>
    <ul class="task-list">
        <?php foreach ($data['tasks'] as $task): ?>
            <li>
                <label class="task-label">
                    <input type="checkbox" data-task-completion="<?= (int) $task['id'] ?>"
                           data-csrf="<?= View::escape($data['csrf']) ?>"
                           data-saved-completion="<?= $task['is_completed'] ? 'true' : 'false' ?>"
                           <?= $task['is_completed'] ? 'checked' : '' ?>>
                    <span class="task-copy">
                        <strong><?= View::escape($task['title']) ?></strong>
                        <?php if ($task['due_date'] !== null): ?>
                            <small><?= View::escape($task['due_date']) ?></small>
                        <?php endif; ?>
                    </span>
                </label>
                <span role="alert" data-completion-error></span>
                <?php if ($task['priority'] !== null): ?>
                    <span class="task-priority" data-priority="<?= (int) $task['priority'] ?>"><?= View::escape(PlanService::PRIORITIES[$task['priority']]) ?></span>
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
