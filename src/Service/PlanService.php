<?php
declare(strict_types=1);

final class PlanService
{
    public const COLORS = [
        '#DBEAFE' => 'Голубой',
        '#DCFCE7' => 'Зелёный',
        '#FEF3C7' => 'Жёлтый',
        '#FCE7F3' => 'Розовый',
        '#EDE9FE' => 'Сиреневый',
    ];
    public const PRIORITIES = [1 => 'Низкий', 2 => 'Средний', 3 => 'Высокий'];
    public const DEFAULTS = [
        'title' => '', 'description' => '', 'due_date' => '', 'priority' => '', 'color' => '#DBEAFE',
    ];

    public function __construct(private Closure $database)
    {
    }

    public function all(int $userId, string $sort = 'due_date'): array
    {
        return array_map($this->withProgress(...), $this->repository()->all($userId, $sort));
    }

    public function find(int $userId, int $id): ?array
    {
        $plan = $this->repository()->find($userId, $id);

        return $plan === null ? null : $this->withProgress($plan);
    }

    public function save(int $userId, ?int $id, array $input): array
    {
        [$values, $fields, $errors] = self::validateCommonFields($input);
        foreach (['description', 'color'] as $name) {
            $value = $input[$name] ?? '';
            if (!is_string($value) || str_contains($value, "\0") || !preg_match('//u', $value)) {
                $errors[$name] = 'Недопустимое значение.';
            }
            $values[$name] = is_string($value) ? $value : '';
            $fields[$name] = trim($values[$name]);
        }

        if (!isset($errors['description']) && preg_match('/.{251}/su', $fields['description']) === 1) {
            $errors['description'] = 'Описание должно содержать не больше 250 символов.';
        }
        if (!isset(self::COLORS[$fields['color']])) {
            $errors['color'] = 'Выберите цвет из списка.';
        }
        if ($id === null && !isset($errors['due_date']) && self::isPastDueDate($fields['due_date'])) {
            $errors['due_date'] = 'Срок должен быть сегодня или позже.';
        }
        if ($errors !== []) {
            return ['values' => $values, 'errors' => $errors];
        }

        $fields['description'] = $fields['description'] === '' ? null : $fields['description'];

        if ($id === null) {
            return ['id' => $this->repository()->create($userId, $fields)];
        }

        $db = ($this->database)();
        $repository = new PlanRepository($db);
        $db->beginTransaction();
        try {
            $plan = $repository->lockForSave($userId, $id);
            if ($plan === null) {
                return ['id' => null];
            }

            $dueDate = $fields['due_date'];
            if ($dueDate !== $plan['due_date'] && $dueDate !== null) {
                if (self::isPastDueDate($dueDate)) {
                    return ['values' => $values, 'errors' => ['due_date' => 'Срок должен быть сегодня или позже.']];
                }

                $latestTaskDate = (new TaskRepository($db))->latestDueDate($userId, $id);
                if ($latestTaskDate !== null && $dueDate < $latestTaskDate) {
                    return ['values' => $values, 'errors' => ['due_date' => 'Срок плана не может быть раньше срока его задач.']];
                }
            }

            $saved = $repository->update($userId, $id, $fields);
            $db->commit();

            return ['id' => $saved ? $id : null];
        } finally {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
        }
    }

    public function delete(int $userId, int $id): bool
    {
        return $this->repository()->delete($userId, $id);
    }

    public static function isPastDueDate(?string $dueDate): bool
    {
        $today = new DateTimeImmutable('today', new DateTimeZone('Europe/Moscow'));

        return $dueDate !== null && $dueDate < $today->format('Y-m-d');
    }

    public static function validateCommonFields(array $input): array
    {
        $values = [];
        $errors = [];
        foreach (['title', 'due_date', 'priority'] as $name) {
            $value = $input[$name] ?? '';
            $values[$name] = is_string($value) ? $value : '';
            if (!is_string($value) || str_contains($value, "\0") || !preg_match('//u', $value)) {
                $errors[$name] = 'Недопустимое значение.';
            }
        }

        $fields = array_map('trim', $values);
        if ($fields['title'] === '') {
            $errors['title'] = 'Введите название.';
        } elseif (preg_match('/\R/u', $values['title']) === 1) {
            $errors['title'] = 'Название должно быть в одну строку.';
        } elseif (preg_match('/.{51}/u', $fields['title']) === 1) {
            $errors['title'] = 'Название должно содержать не больше 50 символов.';
        }

        $date = $fields['due_date'];
        if ($date !== '' && (
            !preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $date, $parts)
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
        )) {
            $errors['due_date'] = 'Введите действительную дату в формате ГГГГ-ММ-ДД.';
        }

        if ($fields['priority'] !== '' && !isset(self::PRIORITIES[$fields['priority']])) {
            $errors['priority'] = 'Выберите приоритет из списка.';
        }
        foreach (['due_date', 'priority'] as $name) {
            if ($fields[$name] === '') {
                $fields[$name] = null;
            }
        }

        return [$values, $fields, $errors];
    }


    private function repository(): PlanRepository
    {
        return new PlanRepository(($this->database)());
    }

    private function withProgress(array $plan): array
    {
        return $plan + ['progress' => PlanProgress::calculate((int) $plan['task_count'], (int) $plan['completed_count'])];
    }
}
