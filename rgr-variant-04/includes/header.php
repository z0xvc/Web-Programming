<?php
$pageTitle = $pageTitle ?? $siteTitle;
$currentPage = $currentPage ?? '';
$authUser = currentUser();
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e($siteTitle) ?></title>
    <link rel="stylesheet" href="styles.css">
    <?php if (!empty($extraScripts)): ?>
        <?php foreach ($extraScripts as $script): ?>
            <script src="<?= e($script) ?>" defer></script>
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
<a class="skip" href="#main">К содержимому</a>
<header>
    <a class="brand" href="index.php"><?= e($siteTitle) ?></a>
    <nav aria-label="Основная навигация">
        <a href="index.php"<?= $currentPage === 'index' ? ' aria-current="page"' : '' ?>>Главная</a>
        <a href="catalog.php"<?= $currentPage === 'catalog' ? ' aria-current="page"' : '' ?>>Новости</a>
        <a href="api-app.php"<?= $currentPage === 'api-app' ? ' aria-current="page"' : '' ?>>API-панель</a>
        <a href="contacts.php"<?= $currentPage === 'contacts' ? ' aria-current="page"' : '' ?>>Контакты</a>
        <a href="saved.php"<?= $currentPage === 'saved' ? ' aria-current="page"' : '' ?>>Избранное</a>
        <?php if ($authUser !== null): ?>
            <a href="profile.php"<?= $currentPage === 'profile' ? ' aria-current="page"' : '' ?>>Профиль</a>
            <?php if ($authUser['role'] === 'admin'): ?>
                <a href="admin.php"<?= $currentPage === 'admin' ? ' aria-current="page"' : '' ?>>Управление</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php"<?= $currentPage === 'login' ? ' aria-current="page"' : '' ?>>Вход</a>
            <a href="register.php"<?= $currentPage === 'register' ? ' aria-current="page"' : '' ?>>Регистрация</a>
        <?php endif; ?>
    </nav>
</header>
<main class="guide" id="main">
