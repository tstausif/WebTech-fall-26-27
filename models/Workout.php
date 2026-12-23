<?php
// Member 2 : completed workouts
class Workout
{
    // name => [usual time, kind]
    public const CATALOG = [
        'Brisk Walking' => ['20-30 minutes', 'Cardio (Beginner)'],
        'Bodyweight Strength' => ['15-20 minutes', 'Strength (Beginner)'],
        'Stretching' => ['10-15 minutes', 'Flexibility (All levels)'],
        'Cycling' => ['20-40 minutes', 'Cardio (All levels)'],
    ];

    public static function addMany(int $userId, array $workouts, int $minutes, string $date): void
    {
        transaction(function () use ($userId, $workouts, $minutes, $date) {
            foreach ($workouts as $workout) {
                query(
                    'INSERT INTO workout_logs (user_id, workout, minutes, logged_on) VALUES (?, ?, ?, ?)',
                    [$userId, $workout, $minutes, $date]
                );
            }
        });
    }

    public static function forUser(int $userId): array
    {
        $sql = 'SELECT id, workout, minutes, logged_on FROM workout_logs WHERE user_id = ? ORDER BY logged_on DESC, id DESC';
        return query($sql, [$userId])->fetchAll();
    }

    public static function delete(int $userId, array $ids): int
    {
        return query(
            'DELETE FROM workout_logs WHERE user_id = ? AND id IN (' . placeholders($ids) . ')',
            [$userId, ...$ids]
        )->rowCount();
    }

    public static function countForUser(int $userId): int
    {
        return (int) query('SELECT COUNT(*) FROM workout_logs WHERE user_id = ?', [$userId])->fetchColumn();
    }

    /** From this Monday until today. */
    public static function countThisWeek(int $userId): int
    {
        $monday = date('Y-m-d', strtotime('monday this week'));
        return (int) query('SELECT COUNT(*) FROM workout_logs WHERE user_id = ? AND logged_on >= ?', [$userId, $monday])->fetchColumn();
    }

    /** Names of the workouts done from this Monday until today, oldest first. */
    public static function thisWeek(int $userId): array
    {
        $monday = date('Y-m-d', strtotime('monday this week'));
        $sql = 'SELECT workout FROM workout_logs WHERE user_id = ? AND logged_on >= ? ORDER BY logged_on, id';
        return query($sql, [$userId, $monday])->fetchAll(PDO::FETCH_COLUMN);
    }

    /** 'cardio', 'strength' or 'flexibility'. The CSS gives each kind its own plate colour. */
    public static function kind(string $workout): string
    {
        return strtolower(strtok(self::CATALOG[$workout][1] ?? 'Cardio', ' '));
    }

    public static function countAll(): int
    {
        return (int) query('SELECT COUNT(*) FROM workout_logs')->fetchColumn();
    }
}
