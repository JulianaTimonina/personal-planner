<?php
declare(strict_types=1);

final class PlanRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function all(int $userId): array
    {
        return $this->query('SELECT * FROM plans WHERE user_id = :user_id ORDER BY id',
            ['user_id' => $userId])->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $userId, int $id): ?array
    {
        $plan = $this->query('SELECT * FROM plans WHERE user_id = :user_id AND id = :id',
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
