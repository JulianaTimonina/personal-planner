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
    ],
    'POST' => [
        '/login' => $auth->login(...),
        '/register' => $auth->register(...),
        '/logout' => $auth->logout(...),
        '/plans' => $plans->save(...),
        '/plans/{id}/edit' => $plans->save(...),
        '/plans/{id}/delete' => $plans->delete(...),
    ],
];
