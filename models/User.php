<?php
// Member 1 : accounts
// #[SensitiveParameter] keeps passwords and answers out of the error log.
class User
{
    // Admin is left out on purpose: nobody can sign up as admin.
    public const SIGNUP_ROLES = ['User', 'Fitness Trainer', 'Nutritionist'];
    public const QUESTIONS = [
        'Which city were you born in?',
        'What was the name of your first school?',
        'What is your favourite book?',
    ];

    public static function find(int $id): ?array
    {
        // login_code changes with the password, see current_user().
        $sql = 'SELECT id, full_name, email, gender, role, age, height_cm, weekly_target, SHA2(password_hash, 256) AS login_code
                FROM users WHERE id = ?';
        return query($sql, [$id])->fetch() ?: null;
    }

    /** False when the email is already used. */
    public static function create(array $user): bool
    {
        try {
            query(
                'INSERT INTO users (full_name, email, password_hash, security_question, security_answer_hash, gender, role)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [
                    $user['full_name'], $user['email'], password_hash($user['password'], PASSWORD_DEFAULT),
                    $user['question'], self::hashAnswer($user['answer']), $user['gender'], $user['role'],
                ]
            );
            return true;
        } catch (PDOException $error) {
            if ($error->errorInfo[1] === 1062) { // MySQL: duplicate value in a UNIQUE column
                return false;
            }
            throw $error;
        }
    }

    /** The user's id and role, or null when the email or password is wrong. */
    public static function checkLogin(string $email, #[SensitiveParameter] string $password): ?array
    {
        $user = query('SELECT id, role, password_hash FROM users WHERE email = ?', [$email])->fetch();
        return $user && password_verify($password, $user['password_hash']) ? $user : null;
    }

    /** Null for an unknown email. The admin cannot use "forgot password". */
    public static function securityQuestion(string $email): ?string
    {
        $sql = "SELECT security_question FROM users WHERE email = ? AND role <> 'Admin'";
        return query($sql, [$email])->fetchColumn() ?: null;
    }

    /** False when the answer is wrong. */
    public static function resetPassword(
        string $email,
        #[SensitiveParameter] string $answer,
        #[SensitiveParameter] string $password
    ): bool
    {
        $sql = "SELECT id, security_answer_hash FROM users WHERE email = ? AND role <> 'Admin'";
        $user = query($sql, [$email])->fetch();
        if (!$user || !password_verify(self::cleanAnswer($answer), $user['security_answer_hash'])) {
            return false;
        }
        query('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        return true;
    }

    public static function updateProfile(int $id, string $name, string $gender, int $age, int $height): void
    {
        query('UPDATE users SET full_name = ?, gender = ?, age = ?, height_cm = ? WHERE id = ?', [$name, $gender, $age, $height, $id]);
    }

    public static function setHeight(int $id, int $height): void
    {
        query('UPDATE users SET height_cm = ? WHERE id = ?', [$height, $id]);
    }

    public static function setWeeklyTarget(int $id, int $target): void
    {
        query('UPDATE users SET weekly_target = ? WHERE id = ?', [$target, $id]);
    }

    public static function all(): array
    {
        return query('SELECT id, full_name, email, role FROM users ORDER BY id')->fetchAll();
    }

    /** Also removes everything these users saved (ON DELETE CASCADE). Admins are never removed. */
    public static function delete(array $ids): int
    {
        return query("DELETE FROM users WHERE role <> 'Admin' AND id IN (" . placeholders($ids) . ')', $ids)->rowCount();
    }

    private static function cleanAnswer(#[SensitiveParameter] string $answer): string
    {
        return mb_strtolower(trim($answer));
    }

    private static function hashAnswer(#[SensitiveParameter] string $answer): string
    {
        return password_hash(self::cleanAnswer($answer), PASSWORD_DEFAULT);
    }
}
