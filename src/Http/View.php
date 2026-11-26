<?php

declare(strict_types=1);

final class View
{
    public function __construct(private string $directory)
    {
    }

    public function render(string $template, string $title, array $data = []): void
    {
        $templatePath = $this->directory . '/' . $template . '.php';
        require $this->directory . '/layout.php';
    }

    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
