<?php $percent = (int) $plan['progress']['percent']; ?>
<div class="progress-block" data-plan-progress="<?= (int) $plan['id'] ?>">
    <p data-progress-text aria-live="polite"><?= $percent ?>% · <?= View::escape($plan['progress']['status']) ?></p>
    <div class="plan-progress" role="progressbar" aria-label="Прогресс плана"
         aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $percent ?>">
        <span style="width: <?= $percent ?>%"></span>
    </div>
</div>
