<?php

declare(strict_types=1);

final class HomeController
{
    public function __construct(private View $view)
    {
    }

    public function show(): void
    {
        if (Session::userId() === null) {
            header('Location: /login');
            return;
        }

        $this->view->render('home', 'Персональный планировщик');
    }
}
