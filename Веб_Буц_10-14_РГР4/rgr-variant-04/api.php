<?php
declare(strict_types=1);
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

try {
    require_once __DIR__ . '/config.php';
    $items = $pdo->query('SELECT id, title, content, created_at, level FROM news ORDER BY created_at DESC, id DESC')->fetchAll();
    echo json_encode([
        'ok' => true,
        'count' => count($items),
        'news' => $items,
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $ex) {
    error_log((string) $ex);
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Ошибка сервера.'], JSON_UNESCAPED_UNICODE);
}
