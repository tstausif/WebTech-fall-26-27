<?php
// Every page: index.php?page=meal. The list of pages is in routes/, one file per member.
require __DIR__ . '/core/bootstrap.php';

try {
    $pages = routes('pages');
    $page = $_GET['page'] ?? 'home';
    if (!is_string($page) || !isset($pages[$page])) {
        http_response_code(404);
        render('site/not-found', ['title' => 'Page Not Found']);
        exit;
    }

    [$controller, $method, $access] = $pages[$page];
    if (!can_access($access)) {
        header('Location: index.php?page=' . (current_user() ? 'home' : 'login'));
        exit;
    }
    (new $controller())->$method();
} catch (PDOException $error) {
    error_log((string) $error);
    http_response_code(500);
    echo 'Database problem. Start MySQL in XAMPP and import database/smartfit.sql (see README.md).';
}
