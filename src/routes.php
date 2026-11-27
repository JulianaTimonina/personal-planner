<?php

declare(strict_types=1);

return [
    'GET' => [
        '/' => $home->show(...),
        '/login' => $auth->showLogin(...),
        '/register' => $auth->showRegister(...),
    ],
    'POST' => [
        '/login' => $auth->login(...),
        '/register' => $auth->register(...),
        '/logout' => $auth->logout(...),
    ],
];
