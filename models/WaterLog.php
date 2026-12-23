<?php
// Member 3 : one row per user per day
class WaterLog
{
    private const ML_PER_KG = 35;
    private const ML_PER_GLASS = 250;

    /** Saving again on the same day replaces that day's row. */
    public static function save(int $userId, string $date, float $weight, int $glasses): void
    {
        query(
            'INSERT INTO water_logs (user_id, logged_on, weight_kg, glasses) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE weight_kg = VALUES(weight_kg), glasses = VALUES(glasses)',
            [$userId, $date, $weight, $glasses]
        );
    }

    /** The day's row with the need worked out, or null when nothing is saved. */
    public static function forDay(int $userId, string $date): ?array
    {
        $row = query('SELECT weight_kg, glasses FROM water_logs WHERE user_id = ? AND logged_on = ?', [$userId, $date])->fetch();
        if (!$row) {
            return null;
        }
        $need = (int) round($row['weight_kg'] * self::ML_PER_KG);
        $drunk = $row['glasses'] * self::ML_PER_GLASS;
        return [
            'weight' => (float) $row['weight_kg'],
            'glasses' => $row['glasses'],
            'need' => $need,
            'drunk' => $drunk,
            'remaining' => max(0, $need - $drunk),
        ];
    }
}
