<?php
// Member 3 : saved results of the calorie calculator. The newest one is the daily target.
class CalorieResult
{
    public const ACTIVITY = [
        '1.2' => 'Sedentary',
        '1.375' => 'Lightly active',
        '1.55' => 'Moderately active',
        '1.725' => 'Very active',
    ];

    /** Mifflin-St Jeor formula, in kcal per day. */
    public static function estimate(int $age, string $sex, float $weight, int $height, float $activity): int
    {
        $bmr = 10 * $weight + 6.25 * $height - 5 * $age + ($sex === 'Male' ? 5 : -161);
        return (int) round($bmr * $activity);
    }

    public static function create(int $userId, int $age, string $sex, float $weight, int $height, string $activity, int $estimate): void
    {
        query(
            'INSERT INTO calorie_results (user_id, age, sex, weight_kg, height_cm, activity, estimate) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$userId, $age, $sex, $weight, $height, $activity, $estimate]
        );
    }

    /** Daily calorie target, or null when the calculator was never used. */
    public static function target(int $userId): ?int
    {
        $estimate = query('SELECT estimate FROM calorie_results WHERE user_id = ? ORDER BY id DESC LIMIT 1', [$userId])->fetchColumn();
        return $estimate === false ? null : (int) $estimate;
    }
}
