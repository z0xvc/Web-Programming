<?php
require_once __DIR__ . '/auth.php';
$user = auth_require_user();
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Памятка по учётной записи</title>
</head>
<body>
<p>Буц Иван Алексеевич · БИ-401 · Лабораторная работа №12</p>
<h1>Памятка по учётной записи</h1>
<p>Вы вошли как <?= auth_e($user['name']) ?> (<?= auth_e($user['email']) ?>).</p>
<p>Эта страница доступна только после входа. Для завершения работы используйте кнопку выхода в профиле.</p>
<p><a href="profile.php">Вернуться в профиль</a></p>
</body>
</html>
