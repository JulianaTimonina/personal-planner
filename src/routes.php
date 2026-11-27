<?php

declare(strict_types=1);

return [
    'GET' => [
        '/' => $home->show(...),
        '/login' => $auth->showLogin(...),
        '/register' => $auth->showRegister(...),
        '/plans/new' => $plans->form(...),
        '/plans/{id}' => $plans->show(...),
        '/plans/{id}/edit' => $plans->form(...),
        '/tasks/new' => $tasks->createForm(...),
        '/plans/{id}/tasks/new' => $tasks->createForm(...),
        '/tasks/{id}/edit' => $tasks->editForm(...),
    ],
    'PATCH' => [
        '/api/tasks/{id}/completion' => $tasks->updateCompletion(...),
    ],
    'POST' => [
        '/login' => $auth->login(...),
        '/register' => $auth->register(...),
        '/logout' => $auth->logout(...),
        '/plans' => $plans->save(...),
        '/plans/{id}/edit' => $plans->save(...),
        '/plans/{id}/delete' => $plans->delete(...),
        '/tasks' => $tasks->create(...),
        '/plans/{id}/tasks' => $tasks->create(...),
        '/tasks/{id}/edit' => $tasks->update(...),
        '/tasks/{id}/delete' => $tasks->delete(...),
    ],
];
