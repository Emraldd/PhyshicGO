<?php
require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? 'PhysicGo';
?>
<!doctype html><html lang="ru"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> — PhysicGo</title><link rel="stylesheet" href="assets/style.css">
</head><body><header class="topbar"><a class="brand" href="<?= logged_in()?'dashboard.php':'index.php' ?>">⚛ PhysicGo</a>
<nav><?php if(logged_in()): ?><a href="dashboard.php">Главная</a><a href="lessons.php">Уроки</a><a href="leaderboard.php">Рейтинг</a><a href="profile.php">Профиль</a><a href="pro.php">Pro</a><a href="logout.php" data-confirm="Выйти из аккаунта?">Выйти</a><?php else: ?><a href="login.php">Войти</a><a href="register.php">Регистрация</a><?php endif; ?></nav></header><main class="container"><?php show_flash(); ?>
