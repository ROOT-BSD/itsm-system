<?php

namespace App\Models;

use App\Core\Database;

/** Особистий колір дашборду (міграція 071): зберігається як #rrggbb у users.dashboard_color; NULL — стандартний вигляд. */
class DashboardTheme
{
    /** hex => назва (готові кольори; користувач може вказати й власний). */
    public const PRESETS = [
        '#0d6efd' => 'Синій',
        '#0aa2c0' => 'Бірюзовий',
        '#198754' => 'Зелений',
        '#7a8f1c' => 'Оливковий',
        '#fd7e14' => 'Помаранчевий',
        '#dc3545' => 'Червоний',
        '#084298' => 'Темно-синій',
        '#4aa3ff' => 'Небесний',
        '#495057' => 'Графітовий',
    ];

    /** Колишні кольори палітри, яких більше немає: зберігаються користувачі зі старим вибором → показуємо синій. */
    private const LEGACY = ['#6f42c1' => '#0d6efd', '#d63384' => '#dc3545'];

    public static function ready(): bool
    {
        static $ready = null;
        if ($ready === null) {
            try {
                Database::connection()->query('SELECT dashboard_color FROM users LIMIT 1');
                $ready = true;
            } catch (\Throwable) {
                $ready = false;
            }
        }
        return $ready;
    }

    /** Нормалізує значення: «#RRGGBB» (малими літерами) або NULL, якщо формат хибний. */
    public static function normalize(?string $value): ?string
    {
        $value = strtolower(trim((string) $value));
        return preg_match('/^#[0-9a-f]{6}$/', $value) ? $value : null;
    }

    /** Колір користувача або NULL (стандартний вигляд). */
    public static function forUser(int $userId): ?string
    {
        if (!self::ready() || $userId <= 0) {
            return null;
        }
        $stmt = Database::connection()->prepare('SELECT dashboard_color FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);
        $color = self::normalize((string) $stmt->fetchColumn());
        return $color !== null ? (self::LEGACY[$color] ?? $color) : null;
    }

    public static function save(int $userId, ?string $color): void
    {
        if (!self::ready()) {
            return;
        }
        Database::connection()->prepare('UPDATE users SET dashboard_color = :c WHERE id = :id')
            ->execute(['c' => self::normalize($color), 'id' => $userId]);
    }
}
