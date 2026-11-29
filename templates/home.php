<?php
$inProgress = 0;
$completed = 0;
foreach ($data['plans'] as $plan) {
    if ($plan['progress']['status'] === 'В работе') {
        $inProgress++;
    } elseif ($plan['progress']['percent'] === 100) {
        $completed++;
    }
}
?>
<dl class="plan-stats" aria-label="Статистика планов">
    <div><dt>Всего планов</dt><dd><?= count($data['plans']) ?></dd></div>
    <div><dt>В работе</dt><dd><?= $inProgress ?></dd></div>
    <div><dt>Завершено</dt><dd><?= $completed ?></dd></div>
</dl>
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
