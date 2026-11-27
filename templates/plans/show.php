<?php $plan = $data['plan']; ?>
<div class="section-heading plan-navigation">
    <a href="/">← Все планы</a>
    <a href="/plans/<?= (int) $plan['id'] ?>/edit">Редактировать план</a>
</div>
<div class="plan-hero" data-plan-color="<?= View::escape($plan['color']) ?>">
    <h1><?= View::escape($title) ?></h1>
    <?php if ($plan['description'] !== null): ?>
        <p class="plan-description"><?= View::escape($plan['description']) ?></p>
    <?php endif; ?>
    <div class="plan-meta">
        <span><?= View::escape($plan['due_date'] ?? 'Без срока') ?></span>
        <span data-priority="<?= (int) $plan['priority'] ?>"><?= View::escape(PlanService::PRIORITIES[$plan['priority']] ?? 'Без приоритета') ?></span>
    </div>
    <div class="hero-progress">
        <span>Прогресс выполнения</span>
        <?php require __DIR__ . '/../components/progress.php'; ?>
    </div>
</div>
<div class="section-heading">
    <h2>Задачи плана</h2>
    <span>Всего <?= count($data['tasks']) ?></span>
</div>
<?php require __DIR__ . '/../components/task-list.php'; ?>
<?php require __DIR__ . '/../components/add-button.php'; ?>
