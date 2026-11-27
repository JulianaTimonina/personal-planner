<?php

declare(strict_types=1);

final class UserRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $query = $this->connection->prepare('SELECT id, password_hash FROM users WHERE email = :email');
        $query->execute(['email' => $email]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        return $user === false ? null : $user;
    }

    public function create(string $email, string $hash): bool
    {
        $query = $this->connection->prepare(
            'INSERT INTO users (email, password_hash) VALUES (:email, :hash) ON CONFLICT (email) DO NOTHING'
        );
        $query->execute(['email' => $email, 'hash' => $hash]);

        return $query->rowCount() === 1;
    }
}
