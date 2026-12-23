<?php
// Shared: Members 1, 3 and 4 use it. One weight per user per day. The newest one is the current weight everywhere.
class WeightLog
{
    public static function save(int $userId, string $date, float $weight): void
    {
        query(
            'INSERT INTO weight_logs (user_id, logged_on, weight_kg) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE weight_kg = VALUES(weight_kg)',
            [$userId, $date, $weight]
        );
    }

    public static function forUser(int $userId): array
    {
        return query('SELECT weight_kg, logged_on FROM weight_logs WHERE user_id = ? ORDER BY logged_on DESC', [$userId])->fetchAll();
    }

    public static function latest(int $userId): ?float
    {
        $sql = 'SELECT weight_kg FROM weight_logs WHERE user_id = ? ORDER BY logged_on DESC LIMIT 1';
        $weight = query($sql, [$userId])->fetchColumn();
        return $weight === false ? null : (float) $weight;
    }
}
