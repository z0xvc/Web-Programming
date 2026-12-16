<?php
require_once __DIR__ . '/includes/bootstrap.php';

$user = requireUser();
header('Cache-Control: no-store');

$pageTitle = 'Профиль';
$currentPage = 'profile';
require __DIR__ . '/includes/header.php';
?>
<h1>Профиль пользователя</h1>
<p><strong>Имя:</strong> <?= e($user['name']) ?></p>
<p><strong>Email:</strong> <?= e($user['email']) ?></p>
<p><strong>Роль:</strong> <?= e($user['role']) ?></p>
<?php if ($user['role'] === 'admin'): ?>
    <p><a class="button" href="admin.php">Открыть управление новостями</a></p>
<?php endif; ?>
<p><a href="saved.php">Перейти к избранным новостям</a></p>
<form method="post" action="logout.php">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <button type="submit">Выйти</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
