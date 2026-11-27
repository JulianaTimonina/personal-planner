<h1><?= View::escape($title) ?></h1>
<?php if ($data['plans'] === []): ?>
    <p>У тебя пока нет планов.</p>
<?php else: ?>
    <div class="plan-grid">
        <?php foreach ($data['plans'] as $plan): ?>
            <?php require __DIR__ . '/components/plan-card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/components/add-button.php'; ?>
