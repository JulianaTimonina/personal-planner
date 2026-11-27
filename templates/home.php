<h1><?= View::escape($title) ?></h1>
<?php if ($data['plans'] === []): ?>
    <p>У тебя пока нет планов.</p>
<?php else: ?>
    <?php require __DIR__ . '/components/sort-select.php'; ?>
    <div class="plan-grid">
        <?php foreach ($data['plans'] as $plan): ?>
            <?php require __DIR__ . '/components/plan-card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<h2>Свободные задачи</h2>
<?php require __DIR__ . '/components/task-list.php'; ?>
<?php require __DIR__ . '/components/add-button.php'; ?>
