<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (currentUser() !== null) {
    header('Location: profile.php', true, 303);
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPostCsrf();
    $rawEmail = field($_POST, 'email');
    $rawPass = field($_POST, 'password');

    if ($rawEmail === null || $rawPass === null) {
        http_response_code(400);
        $error = 'Некорректные данные формы.';
    } else {
        $email = strtolower(trim($rawEmail));
        $password = $rawPass;
        $user = false;
        if (strlen($email) <= 191 && filter_var($email, FILTER_VALIDATE_EMAIL) &&
            strlen($password) >= 12 && strlen($password) <= 72 && strpos($password, "\0") === false) {
            $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        $hash = $user ? $user['password_hash'] : '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
        $ok = password_verify($password, $hash);
        if ($user && $ok) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: profile.php', true, 303);
            exit;
        }
        $error = 'Неверный email или пароль.';
    }
}

$pageTitle = 'Вход';
$currentPage = 'login';
require __DIR__ . '/includes/header.php';
?>
<h1>Вход в систему</h1>
<?php if ($error !== ''): ?>
    <p class="alert" role="alert"><?= e($error) ?></p>
<?php endif; ?>
<form method="post" action="login.php">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <p><label>Email <input type="email" name="email" required autocomplete="username" value="<?= e($email) ?>"></label></p>
    <p><label>Пароль <input type="password" name="password" required autocomplete="current-password"></label></p>
    <button type="submit">Войти</button>
</form>
<p><a href="register.php">Создать учётную запись</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
