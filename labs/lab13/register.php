<?php
require_once __DIR__ . '/bootstrap.php';
$errors = [];
$name = '';
$email = '';
$registered = isset($_GET['done']) && $_GET['done'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_post();
    $name = trim(auth_field($_POST, 'name'));
    $email = strtolower(trim(auth_field($_POST, 'email')));
    $password = auth_field($_POST, 'password');
    $confirmation = auth_field($_POST, 'confirmation');

    if ($name === '' || mb_strlen($name, 'UTF-8') > 80) {
        $errors[] = 'Имя должно содержать от 1 до 80 символов.';
    }
    if (strlen($email) > 191 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email длиной не более 191 байта.';
    }
    if (strlen($password) < 12 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $errors[] = 'Пароль должен содержать от 12 до 72 байт без нулевого байта.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')"
            );
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT)]);
            header('Location: register.php?done=1', true, 303);
            exit;
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Этот email уже зарегистрирован.';
            } else {
                error_log((string) $exception);
                http_response_code(500);
                $errors[] = 'Не удалось создать пользователя. Проверьте журнал сервера.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Регистрация</title>
</head>
<body>
<p>Буц Иван Алексеевич · БИ-401 · Лабораторная работа №13</p>
<h1>Регистрация</h1>
<?php if ($registered): ?>
    <p role="status">Учётная запись создана. Теперь можно <a href="login.php">войти</a>.</p>
<?php endif; ?>
<?php foreach ($errors as $error): ?>
    <p role="alert"><?= auth_e($error) ?></p>
<?php endforeach; ?>
<form method="post" action="register.php">
    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
    <p><label>Имя <input type="text" name="name" maxlength="80" required value="<?= auth_e($name) ?>"></label></p>
    <p><label>Email <input type="email" name="email" maxlength="191" required value="<?= auth_e($email) ?>"></label></p>
    <p><label>Пароль (от 12 до 72 байт) <input type="password" name="password" minlength="12" required autocomplete="new-password"></label></p>
    <p><label>Повторите пароль <input type="password" name="confirmation" minlength="12" required autocomplete="new-password"></label></p>
    <button type="submit">Зарегистрироваться</button>
</form>
<p><a href="login.php">Уже есть учётная запись? Войти</a></p>
<p><a href="login.php">Перейти ко входу</a></p>
</body>
</html>
