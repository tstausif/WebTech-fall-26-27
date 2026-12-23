<?php
/** Make text safe to print inside HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function today(): string
{
    return date('Y-m-d');
}

/** Run one SQL statement with its values bound safely. */
function query(string $sql, array $params = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement;
}

/** "?,?,?" for an SQL IN (...) list. */
function placeholders(array $values): string
{
    return implode(',', array_fill(0, count($values), '?'));
}

/** All writes inside $work are saved together, or none of them. */
function transaction(callable $work): void
{
    if (db()->inTransaction()) {
        $work();
        return;
    }
    db()->beginTransaction();
    try {
        $work();
        db()->commit();
    } catch (Throwable $error) {
        db()->rollBack();
        throw $error;
    }
}

/**
 * The logged-in user, or null. Read from the database on every request, so removing a user
 * or changing the password (which changes login_code) ends every open login at once.
 */
function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = isset($_SESSION['login_code']) ? User::find($_SESSION['user_id']) : null;
        if ($user && $user['login_code'] !== $_SESSION['login_code']) {
            $user = null;
        }
    }
    return $user;
}

function user_id(): int
{
    return current_user()['id'];
}

/** $access is 'all', 'user' (any logged-in user) or one role, e.g. 'Admin'. */
function can_access(string $access): bool
{
    $user = current_user();
    return $access === 'all' || ($user && ($access === 'user' || $access === $user['role']));
}

/** One list ('menu', 'pages' or 'api') put together from every file in routes/. */
function routes(string $list): array
{
    static $files = null;
    $files ??= array_map(fn($file) => require $file, glob(__DIR__ . '/../routes/*.php'));
    return array_merge(...array_column($files, $list));
}

/** The menu groups in screen order, with only the pages this user may open. */
function menu(): array
{
    $pages = routes('pages');
    $order = ['Start', 'Workouts', 'Nutrition', 'Results', 'Account', 'Help'];
    $groups = array_map(
        fn($links) => array_filter($links, fn($page) => can_access($pages[$page][2]), ARRAY_FILTER_USE_KEY),
        routes('menu')
    );
    // Known groups first, in this order. A new group goes to the end.
    return array_filter(array_replace(array_intersect_key(array_flip($order), $groups), $groups));
}

/**
 * Show a view inside the shared layout.
 * title: browser tab. heading: top of the page, same as title when left out.
 * script: a file in public/js, and the CSS file with the same name. init: the function to start.
 */
function render(string $view, array $data = []): void
{
    $data += ['title' => 'SmartFit', 'script' => 'site.js', 'init' => null];
    $data += ['heading' => $data['title']];
    extract($data);
    $user = current_user();
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . "/../views/$view.php";
    require __DIR__ . '/../views/layout/footer.php';
}

/** Remember the user in the session. The new session id stops session stealing by a planted id. */
function log_in(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['login_code'] = User::find($userId)['login_code'];
}
