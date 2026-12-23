<?php
// Member 2 : weekly workout plan
class Schedule
{
    public const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    /** A second workout at the same day and time replaces the first one. */
    public static function addMany(int $userId, array $days, string $workout, string $time): void
    {
        transaction(function () use ($userId, $days, $workout, $time) {
            foreach ($days as $day) {
                query(
                    'INSERT INTO schedules (user_id, day, workout, start_time) VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE workout = VALUES(workout)',
                    [$userId, $day, $workout, $time]
                );
            }
        });
    }

    public static function forUser(int $userId): array
    {
        $sql = "SELECT id, day, workout, TIME_FORMAT(start_time, '%H:%i') AS start_time
                FROM schedules WHERE user_id = ? ORDER BY schedules.day, schedules.start_time";
        return query($sql, [$userId])->fetchAll();
    }

    public static function delete(int $userId, array $ids): int
    {
        return query(
            'DELETE FROM schedules WHERE user_id = ? AND id IN (' . placeholders($ids) . ')',
            [$userId, ...$ids]
        )->rowCount();
    }
}
