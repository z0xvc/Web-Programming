<?php
declare(strict_types=1);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

function jsonReply(array $payload, int $level = 200): void
{
    http_response_code($level);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

try {
    require_once __DIR__ . '/includes/bootstrap.php';
    header('Cache-Control: no-store');
    $user = currentUser();
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $news = $pdo->query('SELECT id, title, content, created_at, level FROM news ORDER BY created_at DESC, id DESC')->fetchAll();
        jsonReply([
            'news' => $news,
            'csrf' => ($user !== null && $user['role'] === 'admin') ? csrfToken() : null,
        ]);
    }

    if ($method !== 'POST') {
        header('Allow: GET, POST');
        jsonReply(['error' => 'Метод не поддерживается.'], 405);
    }

    if ($user === null) {
        jsonReply(['error' => 'Требуется вход в систему.'], 401);
    }
    if ($user['role'] !== 'admin') {
        jsonReply(['error' => 'Недостаточно прав.'], 403);
    }
    if (!isValidCsrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        jsonReply(['error' => 'Неверный CSRF-токен. Обновите список.'], 403);
    }

    $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
    if ($contentType !== 'application/json') {
        jsonReply(['error' => 'Ожидается application/json.'], 415);
    }

    try {
        $data = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $ex) {
        jsonReply(['error' => 'Некорректный JSON.'], 400);
    }

    if (!is_array($data) || !is_string($data['action'] ?? null)) {
        jsonReply(['error' => 'Не указано действие action.'], 400);
    }

    if ($data['action'] === 'create') {
        $rawTitle = is_string($data['title'] ?? null) ? $data['title'] : null;
        $rawContent = is_string($data['content'] ?? null) ? $data['content'] : null;
        $rawLevel = is_string($data['level'] ?? null) ? $data['level'] : null;
        $errors = validateNewsInput($rawTitle, $rawContent, $rawLevel);
        if ($errors) {
            jsonReply(['error' => implode(' ', $errors)], 422);
        }

        $title = trim($rawTitle);
        $content = trim($rawContent);
        $level = trim($rawLevel);
        $stmt = $pdo->prepare('INSERT INTO news (title, content, level) VALUES (?, ?, ?)');
        $stmt->execute([$title, $content, $level]);
        $newId = (int) $pdo->lastInsertId();
        $rowStmt = $pdo->prepare('SELECT id, title, content, created_at, level FROM news WHERE id = ?');
        $rowStmt->execute([$newId]);
        jsonReply(['item' => $rowStmt->fetch()], 201);
    }

    if ($data['action'] === 'delete') {
        $id = positiveId($data['id'] ?? null);
        if ($id === 0) {
            jsonReply(['error' => 'Некорректный идентификатор.'], 422);
        }
        $stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            jsonReply(['error' => 'Новость не найдена.'], 404);
        }
        jsonReply(['deleted' => $id]);
    }

    jsonReply(['error' => 'Неизвестное действие.'], 400);
} catch (Throwable $ex) {
    error_log((string) $ex);
    jsonReply(['error' => 'Внутренняя ошибка сервера.'], 500);
}
