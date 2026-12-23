<?php
// Member 3 : meals eaten by a user
class Meal
{
    public const TYPES = ['Breakfast', 'Lunch', 'Dinner', 'Snack'];

    /** $meal has meal_type, food_name, calories and eaten_on. */
    public static function create(int $userId, array $meal): int
    {
        query(
            'INSERT INTO meals (user_id, meal_type, food_name, calories, eaten_on) VALUES (?, ?, ?, ?, ?)',
            [$userId, $meal['meal_type'], $meal['food_name'], $meal['calories'], $meal['eaten_on']]
        );
        return (int) db()->lastInsertId();
    }

    /** One day, or every day when $date is null. */
    public static function forUser(int $userId, ?string $date): array
    {
        $sql = 'SELECT id, meal_type, food_name, calories, eaten_on FROM meals WHERE user_id = ?';
        $params = [$userId];
        if ($date !== null) {
            $sql .= ' AND eaten_on = ?';
            $params[] = $date;
        }
        return query("$sql ORDER BY eaten_on DESC, meal_type, id", $params)->fetchAll();
    }

    /** False when this user has no meal with this id. */
    public static function update(int $userId, int $id, array $meal): bool
    {
        return query(
            'UPDATE meals SET meal_type = ?, food_name = ?, calories = ?, eaten_on = ? WHERE id = ? AND user_id = ?',
            [$meal['meal_type'], $meal['food_name'], $meal['calories'], $meal['eaten_on'], $id, $userId]
        )->rowCount() === 1;
    }

    public static function delete(int $userId, array $ids): int
    {
        return query(
            'DELETE FROM meals WHERE user_id = ? AND id IN (' . placeholders($ids) . ')',
            [$userId, ...$ids]
        )->rowCount();
    }

    public static function totalCalories(int $userId): int
    {
        return (int) query('SELECT SUM(calories) FROM meals WHERE user_id = ?', [$userId])->fetchColumn();
    }

    public static function countAll(): int
    {
        return (int) query('SELECT COUNT(*) FROM meals')->fetchColumn();
    }
}
