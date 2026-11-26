<?php

declare(strict_types=1);

return [
    'GET' => [
        '/' => static fn () => $view->render('home', 'Персональный планировщик'),
    ],
];
