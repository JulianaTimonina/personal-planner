<?php
declare(strict_types=1);

final class TaskRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function all(int $userId, ?int $planId): array
    {
        $params = ['owner' => $userId];
        $condition = 'plan_id IS NULL';
        $order = 'due_date ASC NULLS LAST, priority DESC NULLS LAST, id';
        if ($planId !== null) {
            $condition = 'plan_id = :plan';
            $params['plan'] = $planId;
        }

        return $this->query("SELECT * FROM tasks WHERE user_id = :owner AND $condition ORDER BY $order",
            $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $userId, int $id, bool $forUpdate = false): ?array
    {
        $sql = 'SELECT * FROM tasks WHERE user_id = :owner AND id = :id';
        $task = $this->query($sql . ($forUpdate ? ' FOR UPDATE' : ''),
            ['owner' => $userId, 'id' => $id])->fetch(PDO::FETCH_ASSOC);

        return $task === false ? null : $task;
    }

    public function latestDueDate(int $userId, int $planId): ?string
    {
        return $this->query('SELECT MAX(due_date) FROM tasks WHERE user_id = :owner AND plan_id = :plan',
            ['owner' => $userId, 'plan' => $planId])->fetchColumn();
    }

    public function create(int $userId, ?int $planId, array $fields): bool
    {
        $sql = 'INSERT INTO tasks (user_id, plan_id, title, due_date, priority) ';
        $params = $fields + ['owner' => $userId];
        if ($planId === null) {
            $sql .= 'VALUES (:owner, NULL, :title, :due_date, :priority)';
        } else {
            $sql .= 'SELECT user_id, id, :title, CAST(:due_date AS date), CAST(:priority AS smallint)
                     FROM plans WHERE user_id = :owner AND id = :plan FOR KEY SHARE';
            $params['plan'] = $planId;
        }

        return $this->query($sql, $params)->rowCount() === 1;
    }

    public function update(int $userId, int $id, array $fields): bool
    {
        return $this->query(
            'UPDATE tasks SET title = :title, due_date = :due_date, priority = :priority
             WHERE user_id = :owner AND id = :id',
            $fields + ['owner' => $userId, 'id' => $id]
        )->rowCount() === 1;
    }

    public function setCompletion(int $userId, int $id, bool $completed): ?array
    {
        $statement = $this->db->prepare(
            'UPDATE tasks SET is_completed = :completed WHERE user_id = :owner AND id = :id
             RETURNING plan_id, is_completed'
        );
        $statement->bindValue(':completed', $completed, PDO::PARAM_BOOL);
        $statement->bindValue(':owner', $userId, PDO::PARAM_INT);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
        $task = $statement->fetch(PDO::FETCH_ASSOC);

        return $task === false ? null : $task;
    }

    public function delete(int $userId, int $id): bool
    {
        return $this->query('DELETE FROM tasks WHERE user_id = :owner AND id = :id',
            ['owner' => $userId, 'id' => $id])->rowCount() === 1;
    }

    private function query(string $sql, array $params): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return $statement;
    }
}
