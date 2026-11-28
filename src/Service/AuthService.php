<?php

declare(strict_types=1);

final class AuthService
{
    public function __construct(private Closure $database)
    {
    }

    public function register(string $email, string $password): array
    {
        $errors = $this->validate($email, $password);
        if (!isset($errors['password']) && preg_match('/(*UCP)\A\S{4,}\z/u', $password) !== 1) {
            $errors['password'] = 'Пароль должен содержать минимум 4 символа без пробелов.';
        }

        if ($errors !== []) {
            return $errors;
        }

        $users = new UserRepository(($this->database)());
        if (!$users->create(strtolower(trim($email)), password_hash($password, PASSWORD_DEFAULT))) {
            return ['email' => 'Этот email уже зарегистрирован.'];
        }

        return [];
    }

    public function authenticate(string $email, string $password): array
    {
        $errors = $this->validate($email, $password);
        if ($errors !== []) {
            return ['errors' => $errors];
        }

        $users = new UserRepository(($this->database)());
        $user = $users->findByEmail(strtolower(trim($email)));
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return ['errors' => ['password' => 'Неверный email или пароль.']];
        }

        return ['userId' => (int) $user['id']];
    }

    private function validate(string $email, string $password): array
    {
        $errors = [];
        if (!filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите корректный email.';
        }

        if ($password === '') {
            $errors['password'] = 'Введите пароль.';
        } elseif (strlen($password) > 72 || str_contains($password, "\0")) {
            $errors['password'] = 'Пароль должен содержать до 72 байт и не содержать нулевой символ.';
        }

        return $errors;
    }
}
