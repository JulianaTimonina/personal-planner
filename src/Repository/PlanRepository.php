<?php
declare(strict_types=1);

final class PlanRepository
{
    private const WITH_COUNTS = 'SELECT p.*, COUNT(t.id) AS task_count,
        COUNT(t.id) FILTER (WHERE t.is_completed) AS completed_count
        FROM plans p LEFT JOIN tasks t ON t.user_id = p.user_id AND t.plan_id = p.id';

    public function __construct(private PDO $db)
    {
    }

    public function all(int $userId, string $sort = 'due_date'): array
    {
        $order = match ($sort) {
            'title' => 'p.title ASC',
            'priority' => 'p.priority DESC NULLS LAST, p.due_date ASC NULLS LAST, p.title ASC',
            default => 'p.due_date ASC NULLS LAST, p.priority DESC NULLS LAST, p.title ASC',
        };

        return $this->query(self::WITH_COUNTS . " WHERE p.user_id = :user_id GROUP BY p.id ORDER BY $order, p.id",
            ['user_id' => $userId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $userId, int $id): ?array
    {
        $plan = $this->query(self::WITH_COUNTS . ' WHERE p.user_id = :user_id AND p.id = :id GROUP BY p.id',
            ['user_id' => $userId, 'id' => $id])->fetch(PDO::FETCH_ASSOC);

        return $plan === false ? null : $plan;
    }

    public function lockForSave(int $userId, int $id): ?array
    {
        $plan = $this->query('SELECT due_date FROM plans WHERE user_id = :user_id AND id = :id FOR UPDATE',
            ['user_id' => $userId, 'id' => $id])->fetch(PDO::FETCH_ASSOC);

        return $plan === false ? null : $plan;
    }

    public function create(int $userId, array $fields): int
    {
        return (int) $this->query(
            'INSERT INTO plans (user_id, title, description, due_date, priority, color)
             VALUES (:user_id, :title, :description, :due_date, :priority, :color) RETURNING id',
            $fields + ['user_id' => $userId]
        )->fetchColumn();
    }

    public function update(int $userId, int $id, array $fields): bool
    {
        return $this->query(
            'UPDATE plans SET title = :title, description = :description, due_date = :due_date,
             priority = :priority, color = :color WHERE user_id = :user_id AND id = :id',
            $fields + ['user_id' => $userId, 'id' => $id]
        )->rowCount() === 1;
    }

    public function delete(int $userId, int $id): bool
    {
        return $this->query('DELETE FROM plans WHERE user_id = :user_id AND id = :id',
            ['user_id' => $userId, 'id' => $id])->rowCount() === 1;
    }

    private function query(string $sql, array $params): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}
