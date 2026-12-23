<?php
// Loaded first by index.php (pages) and api.php (AJAX).
date_default_timezone_set('Asia/Dhaka');

// SameSite=Lax: other websites cannot send POST requests as the logged-in user.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/../config/database.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/Validator.php';

spl_autoload_register(function (string $class): void {
    foreach (['models', 'controllers'] as $folder) {
        $file = __DIR__ . "/../$folder/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});
