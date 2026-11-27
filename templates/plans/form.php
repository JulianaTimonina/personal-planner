<?php
$values = $data['values'];
$errors = $data['errors'];
$priority = (string) ($values['priority'] ?? '');
$color = $values['color'];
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
            <label for="description">Описание</label>
            <textarea id="description" name="description" rows="4"><?= View::escape($values['description'] ?? '') ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <p role="alert"><?= View::escape($errors['description']) ?></p>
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
        <fieldset>
            <legend>Цвет карточки</legend>
            <div class="form-options">
                    <?php if (!isset(PlanService::COLORS[$color])): ?>
                        <label><input type="radio" name="color" value="<?= View::escape($color) ?>" checked> <?= View::escape($color) ?></label>
                    <?php endif; ?>
                    <?php foreach (PlanService::COLORS as $value => $label): ?>
                        <label class="color-option" data-plan-color="<?= View::escape($value) ?>" title="<?= View::escape($label) ?>">
                            <input class="visually-hidden" type="radio" name="color" value="<?= View::escape($value) ?>"<?= $color === $value ? ' checked' : '' ?>>
                            <span aria-hidden="true"></span>
                            <span class="visually-hidden"><?= View::escape($label) ?></span>
                        </label>
                    <?php endforeach; ?>
            </div>
            <?php if (isset($errors['color'])): ?>
                <p role="alert"><?= View::escape($errors['color']) ?></p>
            <?php endif; ?>
        </fieldset>
        <div class="form-actions">
            <a href="/">Отмена</a>
            <button type="submit">Сохранить</button>
        </div>
    </form>
</section>
