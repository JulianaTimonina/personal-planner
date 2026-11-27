<?php
declare(strict_types=1);

final class TaskService
{
    public const DEFAULTS = ['title' => '', 'due_date' => '', 'priority' => ''];

    public function __construct(private Closure $database)
    {
    }

    public function all(int $userId, ?int $planId = null): array
    {
        return $this->repository()->all($userId, $planId);
    }

    public function find(int $userId, int $id): ?array
    {
        return $this->repository()->find($userId, $id);
    }

    public function save(int $userId, ?int $planId, ?int $taskId, array $input): array
    {
        [$values, $fields, $errors] = PlanService::validateCommonFields($input);
        if ($errors !== []) {
            return ['values' => $values, 'errors' => $errors];
        }

        $repository = $this->repository();
        $saved = $taskId === null
            ? $repository->create($userId, $planId, $fields)
            : $repository->update($userId, $taskId, $fields);

        return ['saved' => $saved];
    }

    public function setCompletion(int $userId, int $id, bool $completed): ?array
    {
        $db = ($this->database)();
        $db->beginTransaction();
        try {
            $task = (new TaskRepository($db))->setCompletion($userId, $id, $completed);
            $result = null;
            if ($task !== null) {
                $planProgress = null;
                if ($task['plan_id'] !== null) {
                    $planId = (int) $task['plan_id'];
                    $plan = (new PlanRepository($db))->find($userId, $planId);
                    $planProgress = ['id' => $planId] + PlanProgress::calculate(
                        (int) $plan['task_count'],
                        (int) $plan['completed_count'],
                    );
                }
                $result = ['is_completed' => (bool) $task['is_completed'], 'plan' => $planProgress];
            }
            $db->commit();

            return $result;
        } catch (Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
    }

    public function delete(int $userId, int $id): bool
    {
        return $this->repository()->delete($userId, $id);
    }

    private function repository(): TaskRepository
    {
        return new TaskRepository(($this->database)());
    }
}
