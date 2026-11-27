<?php
declare(strict_types=1);

final class PlanProgress
{
    public static function calculate(int $total, int $completed): array
    {
        if ($total === 0 || $completed === 0) {
            return ['status' => 'Не начат', 'percent' => 0];
        }

        if ($completed === $total) {
            return ['status' => 'Завершён', 'percent' => 100];
        }

        return [
            'status' => 'В работе',
            'percent' => max(1, min(99, (int) round(100 * $completed / $total))),
        ];
    }
}
