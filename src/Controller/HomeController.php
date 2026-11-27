<?php

declare(strict_types=1);

final class HomeController
{
    public function __construct(private View $view, private PlanService $plans, private TaskService $tasks)
    {
    }

    public function show(): void
    {
        $userId = Session::userId();
        if ($userId === null) {
            header('Location: /login');
            return;
        }

        $sort = $_GET['sort'] ?? $_SESSION['plan_sort'] ?? 'due_date';
        if (!in_array($sort, ['title', 'due_date', 'priority'], true)) {
            $sort = 'due_date';
        }
        $_SESSION['plan_sort'] = $sort;

        $this->view->render('home', 'Персональный планировщик', [
            'plans' => $this->plans->all($userId, $sort),
            'planSort' => $sort,
            'tasks' => $this->tasks->all($userId),
            'csrf' => Csrf::token(),
        ]);
    }
}
