<?php
$current = $_GET['page'] ?? 'home';
$style = basename($script, '.js') . '.css';
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title> <?= e($title) ?> | SmartFit </title>
        <link rel="icon" href="public/images/logo.png">
        <link rel="stylesheet" href="public/css/style.css">
        <link rel="stylesheet" href="public/css/<?= $style ?>">
    </head>
    <body>
        <header class="side">
            <a class="brand" href="index.php"> <img src="public/images/logo.png" id="logo" alt="SmartFit home"> </a>
            <button type="button" id="menuButton" aria-expanded="false" aria-controls="menu"> Menu </button>

            <nav class="topnav" id="menu" aria-label="Main">
                <?php foreach (menu() as $group => $links): ?>
                    <?php if (count($links) > 1): ?>
                        <p> <?= $group ?> </p>
                    <?php endif; ?>
                    <ul>
                        <?php foreach ($links as $page => $label): ?>
                            <li> <a href="index.php?page=<?= $page ?>" <?= $page === $current ? 'aria-current="page"' : '' ?>> <?= $label ?> </a> </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
                <?php if ($user): ?>
                    <a href="#" id="logout"> Logout (<?= e($user['full_name']) ?>) </a>
                <?php endif; ?>
            </nav>
        </header>

        <main>
            <h1> <?= e($heading) ?> </h1>
