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

        $this->view->render('home', 'Персональный планировщик', [
            'plans' => $this->plans->all($userId),
            'tasks' => $this->tasks->all($userId),
            'csrf' => Csrf::token(),
        ]);
    }
}
