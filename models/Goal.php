<?php
// Shared: Members 1 and 2. The profile page and the goal page edit the same goals
class Goal
{
    public const OPTIONS = ['Stay healthy', 'Lose weight', 'Build muscle', 'Improve endurance'];

    public static function forUser(int $userId): array
    {
        return query('SELECT goal FROM user_goals WHERE user_id = ?', [$userId])->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function replace(int $userId, array $goals): void
    {
        transaction(function () use ($userId, $goals) {
            query('DELETE FROM user_goals WHERE user_id = ?', [$userId]);
            foreach ($goals as $goal) {
                query('INSERT INTO user_goals (user_id, goal) VALUES (?, ?)', [$userId, $goal]);
            }
        });
    }
}
