<form method="get" action="/">
    <label class="visually-hidden" for="plan-sort">Сортировка планов</label>
    <select id="plan-sort" name="sort" onchange="this.form.requestSubmit()">
        <option value="title"<?= $data['planSort'] === 'title' ? ' selected' : '' ?>>По названию</option>
        <option value="due_date"<?= $data['planSort'] === 'due_date' ? ' selected' : '' ?>>По сроку</option>
        <option value="priority"<?= $data['planSort'] === 'priority' ? ' selected' : '' ?>>По приоритету</option>
    </select>
    <noscript><button type="submit">Применить</button></noscript>
</form>
