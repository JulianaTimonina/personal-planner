<?php

declare(strict_types=1);

final class AuthController
{
    public function __construct(private View $view, private AuthService $auth)
    {
    }

    public function showLogin(): void
    {
        $this->showForm('login', 'Вход');
    }

    public function showRegister(): void
    {
        $this->showForm('register', 'Регистрация');
    }

    public function register(): void
    {
        if (!$this->checkCsrf()) {
            return;
        }

        [$email, $password] = $this->credentials();
        $errors = $this->auth->register($email, $password);
        if ($errors !== []) {
            $this->showForm('register', 'Регистрация', $email, $errors);
            return;
        }

        header('Location: /login', true, 303);
    }

    public function login(): void
    {
        if (!$this->checkCsrf()) {
            return;
        }

        [$email, $password] = $this->credentials();
        $result = $this->auth->authenticate($email, $password);
        if (isset($result['errors'])) {
            $this->showForm('login', 'Вход', $email, $result['errors']);
            return;
        }

        Session::login($result['userId']);
        header('Location: /', true, 303);
    }

    public function logout(): void
    {
        if ($this->checkCsrf()) {
            Session::logout();
            header('Location: /login', true, 303);
        }
    }

    private function credentials(): array
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        return [is_string($email) ? $email : '', is_string($password) ? $password : ''];
    }

    private function showForm(string $template, string $title, string $email = '', array $errors = []): void
    {
        if ($errors !== []) {
            http_response_code(422);
        }

        $this->view->render("auth/$template", $title, [
            'email' => $email,
            'errors' => $errors,
            'csrf' => Csrf::token(),
        ]);
    }

    private function checkCsrf(): bool
    {
        if (Csrf::isValid($_POST['csrf_token'] ?? null)) {
            return true;
        }

        http_response_code(403);
        $this->view->render('errors/error', 'Доступ запрещён', [
            'code' => 403,
            'message' => 'Не удалось проверить форму. Откройте страницу заново и повторите действие.',
        ]);

        return false;
    }
}
