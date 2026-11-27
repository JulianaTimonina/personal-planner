<?php
declare(strict_types=1);

final class PlanController
{
    public function __construct(private View $view, private PlanService $plans, private TaskService $tasks)
    {
    }

    public function show(int $id): void
    {
        $userId = $this->requireUser();
        if ($userId === null) {
            return;
        }

        $plan = $this->find($userId, $id);
        if ($plan !== null) {
            $this->view->render('plans/show', $plan['title'], [
                'plan' => $plan,
                'tasks' => $this->tasks->all($userId, $id),
                'csrf' => Csrf::token(),
            ]);
        }
    }

    public function form(?int $id = null): void
    {
        $userId = $this->requireUser();
        if ($userId === null) {
            return;
        }

        $values = $id === null ? PlanService::DEFAULTS : $this->find($userId, $id);
        if ($values !== null) {
            $this->renderForm($id, $values);
        }
    }

    public function save(?int $id = null): void
    {
        $userId = $this->requireWriter();
        if ($userId === null || ($id !== null && $this->find($userId, $id) === null)) {
            return;
        }

        $result = $this->plans->save($userId, $id, $_POST);
        if (isset($result['errors'])) {
            http_response_code(422);
            $this->renderForm($id, $result['values'], $result['errors']);
        } elseif ($result['id'] === null) {
            $this->notFound();
        } else {
            header('Location: /plans/' . $result['id'], true, 303);
        }
    }

    public function delete(int $id): void
    {
        $userId = $this->requireWriter();
        if ($userId === null) {
            return;
        }

        if (!$this->plans->delete($userId, $id)) {
            $this->notFound();
            return;
        }

        header('Location: /', true, 303);
    }

    private function requireUser(): ?int
    {
        $userId = Session::userId();
        if ($userId === null) {
            header('Location: /login');
        }

        return $userId;
    }

    private function requireWriter(): ?int
    {
        $userId = $this->requireUser();
        if ($userId !== null && !Csrf::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $this->view->render('errors/error', 'Доступ запрещён', [
                'code' => 403,
                'message' => 'Не удалось проверить форму. Откройте страницу заново и повторите действие.',
            ]);
            return null;
        }

        return $userId;
    }

    private function find(int $userId, int $id): ?array
    {
        $plan = $this->plans->find($userId, $id);
        if ($plan === null) {
            $this->notFound();
        }

        return $plan;
    }

    private function notFound(): void
    {
        http_response_code(404);
        $this->view->render('errors/error', 'План не найден', [
            'code' => 404,
            'message' => 'План по этому адресу не найден.',
        ]);
    }

    private function renderForm(?int $id, array $values, array $errors = []): void
    {
        $this->view->render('plans/form', $id === null ? 'Новый план' : 'Редактирование плана', [
            'action' => $id === null ? '/plans' : "/plans/$id/edit",
            'values' => $values,
            'errors' => $errors,
            'csrf' => Csrf::token(),
        ]);
    }
}
