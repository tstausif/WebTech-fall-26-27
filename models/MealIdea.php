<?php
// Member 3 : example meals that everyone sees on the Meals page. Nutritionists manage them.
class MealIdea
{
    public static function all(): array
    {
        return query('SELECT id, meal_type, food_name, calories FROM meal_ideas ORDER BY meal_type, food_name')->fetchAll();
    }

    /** $idea has meal_type, food_name and calories. */
    public static function create(array $idea): void
    {
        query(
            'INSERT INTO meal_ideas (meal_type, food_name, calories) VALUES (?, ?, ?)',
            [$idea['meal_type'], $idea['food_name'], $idea['calories']]
        );
    }

    /** False when there is no idea with this id. */
    public static function update(int $id, array $idea): bool
    {
        return query(
            'UPDATE meal_ideas SET meal_type = ?, food_name = ?, calories = ? WHERE id = ?',
            [$idea['meal_type'], $idea['food_name'], $idea['calories'], $id]
        )->rowCount() === 1;
    }

    /** Meals that users already logged from an idea are not changed. */
    public static function delete(array $ids): int
    {
        return query('DELETE FROM meal_ideas WHERE id IN (' . placeholders($ids) . ')', $ids)->rowCount();
    }
}
