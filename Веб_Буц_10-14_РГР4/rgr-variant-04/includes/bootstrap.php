<?php
declare(strict_types=1);

session_name('VARIANT04SESSID');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'path' => '/',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once dirname(__DIR__) . '/config.php';

$siteTitle = 'Научные новости';
$perPage = 6;

function allowedLevels(): array
{
    return ['Колледж', 'Город', 'Регион'];
}

function levelClass(string $level): string
{
    if ($level === 'Колледж') {
        return 'tag tag-new';
    }
    if ($level === 'Город') {
        return 'tag tag-work';
    }
    if ($level === 'Регион') {
        return 'tag tag-done';
    }
    return 'tag';
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(array $source, string $key): ?string
{
    if (!array_key_exists($key, $source)) {
        return '';
    }
    if (!is_string($source[$key])) {
        return null;
    }
    return $source[$key];
}

function positiveId($value): int
{
    if (!is_int($value) && !is_string($value)) {
        return 0;
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? 0 : (int) $id;
}

function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function isValidCsrf($token): bool
{
    return is_string($token) && hash_equals(csrfToken(), $token);
}

function checkPostCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Метод не поддерживается.');
    }
    if (!isValidCsrf($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('Неверный или устаревший CSRF-токен.');
    }
}

function currentUser(): ?array
{
    global $pdo;
    $id = $_SESSION['user_id'] ?? null;
    if (!is_int($id) || $id < 1) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $user;
}

function requireUser(): array
{
    $user = currentUser();
    if ($user === null) {
        header('Location: login.php', true, 303);
        exit;
    }
    return $user;
}

function requireAdmin(): array
{
    $user = requireUser();
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Доступ запрещён. Требуются права администратора.');
    }
    return $user;
}

function newsStats(array $items): array {
    $total = count($items);
    $sum = 0;
    foreach ($items as $item) { $sum += mb_strlen($item['title'], 'UTF-8'); }
    return ['total'=>$total, 'avg_title'=>$total ? round($sum / $total, 1) : 0];
}

// Особенность варианта: пояснение уровня без изменения значения в БД.
function levelLabel(string $level): string {
    $labels = ['Колледж'=>'Исследования нашего колледжа', 'Город'=>'Наука рядом: городские проекты', 'Регион'=>'Открытия и исследования региона'];
    return $labels[$level] ?? $level;
}

function validateNewsInput(?string $rawTitle, ?string $rawContent, ?string $rawLevel): array
{
    $errors = [];
    if ($rawTitle === null || $rawContent === null || $rawLevel === null) {
        return ['Некорректный тип переданных полей.'];
    }
    $title = trim($rawTitle);
    $content = trim($rawContent);
    $level = trim($rawLevel);

    if (!mb_check_encoding($title, 'UTF-8') || mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 120) {
        $errors[] = 'Заголовок должен содержать от 3 до 120 символов.';
    }
    if (!mb_check_encoding($content, 'UTF-8') || mb_strlen($content, 'UTF-8') < 20 || mb_strlen($content, 'UTF-8') > 3000) {
        $errors[] = 'Описание должно содержать от 20 до 3000 символов.';
    }
    if (!in_array($level, allowedLevels(), true)) {
        $errors[] = 'Уровень должен быть одним из значений: Колледж, Город, Регион.';
    }
    return $errors;
}

function shortText(string $text, int $limit = 140): string
{
    if (mb_strlen($text, 'UTF-8') <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit, 'UTF-8') . '…';
}
