<?php
require_once __DIR__ . '/includes/bootstrap.php';

$errors = [];
$name = '';
$email = '';
$done = isset($_GET['done']) && $_GET['done'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPostCsrf();
    $rawName = field($_POST, 'name');
    $rawEmail = field($_POST, 'email');
    $rawPass = field($_POST, 'password');
    $rawConf = field($_POST, 'confirmation');

    if ($rawName === null || $rawEmail === null || $rawPass === null || $rawConf === null) {
        http_response_code(400);
        $errors[] = 'Некорректный формат данных формы.';
    } else {
        $name = trim($rawName);
        $email = strtolower(trim($rawEmail));
        $password = $rawPass;
        $confirmation = $rawConf;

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
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')");
                $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT)]);
                header('Location: register.php?done=1', true, 303);
                exit;
            } catch (PDOException $ex) {
                if ((int) ($ex->errorInfo[1] ?? 0) === 1062) {
                    $errors[] = 'Этот email уже зарегистрирован.';
                } else {
                    error_log((string) $ex);
                    http_response_code(500);
                    $errors[] = 'Ошибка при сохранении пользователя.';
                }
            }
        }
    }
}

$pageTitle = 'Регистрация';
$currentPage = 'register';
require __DIR__ . '/includes/header.php';
?>
<h1>Регистрация</h1>
<?php if ($done): ?>
    <p class="status-ok" role="status">Учётная запись создана. <a href="login.php">Перейти ко входу</a>.</p>
<?php endif; ?>
<?php foreach ($errors as $err): ?>
    <p class="alert" role="alert"><?= e($err) ?></p>
<?php endforeach; ?>

<form method="post" action="register.php">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <p><label>Имя <input type="text" name="name" maxlength="80" required value="<?= e($name) ?>"></label></p>
    <p><label>Email <input type="email" name="email" maxlength="191" required value="<?= e($email) ?>"></label></p>
    <p><label>Пароль (12–72 байта) <input type="password" name="password" minlength="12" required autocomplete="new-password"></label></p>
    <p><label>Повтор пароля <input type="password" name="confirmation" minlength="12" required autocomplete="new-password"></label></p>
    <button type="submit">Зарегистрироваться</button>
</form>
<p><a href="login.php">Уже есть аккаунт? Войти</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
