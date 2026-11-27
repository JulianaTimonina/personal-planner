<section aria-labelledby="plans-heading">
    <div class="section-heading">
        <h1 id="plans-heading">Планы</h1>
        <?php if ($data['plans'] !== []): ?>
            <?php require __DIR__ . '/components/sort-select.php'; ?>
        <?php endif; ?>
    </div>
    <div class="plan-grid">
        <?php foreach ($data['plans'] as $plan): ?>
            <?php require __DIR__ . '/components/plan-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
<section class="free-tasks">
    <h2>Свободные задачи</h2>
    <?php require __DIR__ . '/components/task-list.php'; ?>
</section>
<?php require __DIR__ . '/components/add-button.php'; ?>
