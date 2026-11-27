<?php
declare(strict_types=1);

final class TaskController
{
    public function __construct(private View $view, private TaskService $tasks, private PlanService $plans)
    {
    }

    public function createForm(?int $planId = null): void
    {
        $userId = $this->requireUser();
        if ($userId !== null && $this->planAvailable($userId, $planId)) {
            $this->renderForm($planId, null, TaskService::DEFAULTS);
        }
    }

    public function editForm(int $id): void
    {
        $userId = $this->requireUser();
        if ($userId === null) {
            return;
        }

        $task = $this->find($userId, $id);
        if ($task !== null) {
            $this->renderForm($this->planId($task), $id, $task);
        }
    }

    public function create(?int $planId = null): void
    {
        $userId = $this->requireUser(write: true);
        if ($userId !== null && $this->planAvailable($userId, $planId)) {
            $this->save($userId, $planId, null);
        }
    }

    public function update(int $id): void
    {
        $userId = $this->requireUser(write: true);
        if ($userId === null) {
            return;
        }

        $task = $this->find($userId, $id);
        if ($task !== null) {
            $this->save($userId, $this->planId($task), $id);
        }
    }

    public function delete(int $id): void
    {
        $userId = $this->requireUser(write: true);
        if ($userId === null) {
            return;
        }

        $task = $this->find($userId, $id);
        if ($task === null) {
            return;
        }
        if (!$this->tasks->delete($userId, $id)) {
            $this->notFound();
            return;
        }

        $this->redirect($this->planId($task));
    }

    private function save(int $userId, ?int $planId, ?int $taskId): void
    {
        $result = $this->tasks->save($userId, $planId, $taskId, $_POST);
        if (isset($result['errors'])) {
            http_response_code(422);
            $this->renderForm($planId, $taskId, $result['values'], $result['errors']);
        } elseif (!$result['saved']) {
            $this->notFound();
        } else {
            $this->redirect($planId);
        }
    }

    private function requireUser(bool $write = false): ?int
    {
        $userId = Session::userId();
        if ($userId === null) {
            header('Location: /login');
            return null;
        }
        if ($write && !Csrf::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $this->view->render('errors/error', 'Доступ запрещён', [
                'code' => 403,
                'message' => 'Не удалось проверить форму. Откройте страницу заново и повторите действие.',
            ]);
            return null;
        }

        return $userId;
    }

    private function planAvailable(int $userId, ?int $planId): bool
    {
        if ($planId === null || $this->plans->find($userId, $planId) !== null) {
            return true;
        }

        $this->notFound();
        return false;
    }

    private function find(int $userId, int $id): ?array
    {
        $task = $this->tasks->find($userId, $id);
        if ($task === null) {
            $this->notFound();
        }

        return $task;
    }

    private function notFound(): void
    {
        http_response_code(404);
        $this->view->render('errors/error', 'Страница не найдена', [
            'code' => 404,
            'message' => 'Задача или план по этому адресу не найдены.',
        ]);
    }

    private function planId(array $task): ?int
    {
        return $task['plan_id'] === null ? null : (int) $task['plan_id'];
    }

    private function returnPath(?int $planId): string
    {
        return $planId === null ? '/' : "/plans/$planId";
    }

    private function redirect(?int $planId): void
    {
        header('Location: ' . $this->returnPath($planId), true, 303);
    }

    private function renderForm(?int $planId, ?int $taskId, array $values, array $errors = []): void
    {
        $back = $this->returnPath($planId);
        $action = $planId === null ? '/tasks' : "$back/tasks";
        $this->view->render('tasks/form', $taskId === null ? 'Новая задача' : 'Редактирование задачи', [
            'back' => $back,
            'action' => $taskId === null ? $action : "/tasks/$taskId/edit",
            'values' => $values,
            'errors' => $errors,
            'csrf' => Csrf::token(),
        ]);
    }
}
