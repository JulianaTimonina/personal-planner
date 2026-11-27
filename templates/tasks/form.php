<?php
$values = $data['values'];
$errors = $data['errors'];
$priority = (string) ($values['priority'] ?? '');
?>
<p><a href="<?= View::escape($data['back']) ?>">Назад к списку задач</a></p>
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
    <button type="submit">Сохранить</button>
</form>
