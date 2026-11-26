<?php

declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $host = getenv('PGHOST') ?: '127.0.0.1';
        $port = getenv('PGPORT') ?: '5432';
        $name = getenv('PGDATABASE') ?: 'personal_planner';
        $user = getenv('PGUSER') ?: 'postgres';
        $password = getenv('PGPASSWORD');

        return new PDO(
            "pgsql:host=$host;port=$port;dbname=$name",
            $user,
            $password === false ? '' : $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
            ],
        );
    }
}
