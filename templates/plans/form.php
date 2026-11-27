<?php
$values = $data['values'];
$errors = $data['errors'];
$priority = (string) ($values['priority'] ?? '');
$color = $values['color'];
?>
<p><a href="/">Все планы</a></p>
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
    <div>
        <label for="priority">Приоритет</label>
        <select id="priority" name="priority">
            <option value="">Без приоритета</option>
            <?php if ($priority !== '' && !isset(PlanService::PRIORITIES[$priority])): ?>
                <option value="<?= View::escape($priority) ?>" selected><?= View::escape($priority) ?></option>
            <?php endif; ?>
            <?php foreach (PlanService::PRIORITIES as $value => $label): ?>
                <option value="<?= $value ?>"<?= $priority === (string) $value ? ' selected' : '' ?>><?= View::escape($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['priority'])): ?>
            <p role="alert"><?= View::escape($errors['priority']) ?></p>
        <?php endif; ?>
    </div>
    <div>
        <label for="color">Цвет карточки</label>
        <select id="color" name="color">
            <?php if (!isset(PlanService::COLORS[$color])): ?>
                <option value="<?= View::escape($color) ?>" selected><?= View::escape($color) ?></option>
            <?php endif; ?>
            <?php foreach (PlanService::COLORS as $value => $label): ?>
                <option value="<?= View::escape($value) ?>"<?= $color === $value ? ' selected' : '' ?>><?= View::escape($label) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['color'])): ?>
            <p role="alert"><?= View::escape($errors['color']) ?></p>
        <?php endif; ?>
    </div>
    <button type="submit">Сохранить</button>
</form>
