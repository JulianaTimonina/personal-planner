<?php $plan = $data['plan']; ?>
<p><a href="/">Все планы</a></p>
<h1><?= View::escape($title) ?></h1>
<?php if ($plan['description'] !== null): ?>
    <p class="plan-description"><?= View::escape($plan['description']) ?></p>
<?php endif; ?>
<dl>
    <dt>Срок</dt>
    <dd><?= View::escape($plan['due_date'] ?? 'Не указан') ?></dd>
    <dt>Приоритет</dt>
    <dd><?= View::escape(PlanService::PRIORITIES[$plan['priority']] ?? 'Не указан') ?></dd>
</dl>
<?php require __DIR__ . '/../components/progress.php'; ?>
<p><a href="/plans/<?= (int) $plan['id'] ?>/edit">Редактировать план</a></p>
<h2>Задачи</h2>
<?php require __DIR__ . '/../components/task-list.php'; ?>
<?php require __DIR__ . '/../components/add-button.php'; ?>
