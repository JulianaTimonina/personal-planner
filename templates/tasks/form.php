<?php
$values = $data['values'];
$errors = $data['errors'];
$priority = (string) ($values['priority'] ?? '');
?>
<section class="form-panel">
    <h1><?= View::escape($title) ?></h1>
    <form class="plan-form" method="post" action="<?= View::escape($data['action']) ?>">
        <input type="hidden" name="csrf_token" value="<?= View::escape($data['csrf']) ?>">
        <div>
            <label for="title">Название</label>
            <input id="title" name="title" value="<?= View::escape($values['title']) ?>" required>
            <?php if (isset($errors['title'])): ?>
                <p role="alert"><?= View::escape($errors['title']) ?></p>
            <?php endif; ?>
        </div>
        <div>
            <label for="due_date">Срок</label>
            <?php $dateError = isset($errors['due_date']); ?>
            <input type="<?= $dateError ? 'text' : 'date' ?>" id="due_date" name="due_date"
                   value="<?= View::escape($values['due_date'] ?? '') ?>">
            <?php if ($dateError): ?>
                <p role="alert"><?= View::escape($errors['due_date']) ?></p>
            <?php endif; ?>
        </div>
        <fieldset>
            <legend>Приоритет</legend>
            <div class="form-options">
                <label><input type="radio" name="priority" value=""<?= $priority === '' ? ' checked' : '' ?>> Без приоритета</label>
                    <?php if ($priority !== '' && !isset(PlanService::PRIORITIES[$priority])): ?>
                        <label><input type="radio" name="priority" value="<?= View::escape($priority) ?>" checked> <?= View::escape($priority) ?></label>
                    <?php endif; ?>
                    <?php foreach (PlanService::PRIORITIES as $value => $label): ?>
                        <label data-priority="<?= $value ?>">
                            <input type="radio" name="priority" value="<?= $value ?>"<?= $priority === (string) $value ? ' checked' : '' ?>>
                            <?= View::escape($label) ?>
                        </label>
                    <?php endforeach; ?>
            </div>
            <?php if (isset($errors['priority'])): ?>
                <p role="alert"><?= View::escape($errors['priority']) ?></p>
            <?php endif; ?>
        </fieldset>
        <div class="form-actions">
            <a href="<?= View::escape($data['back']) ?>">Отмена</a>
            <button type="submit">Сохранить</button>
        </div>
    </form>
</section>
