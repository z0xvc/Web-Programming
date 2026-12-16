<?php
declare(strict_types=1);

require_once __DIR__ . '/access.php';
auth_require_admin();
header('Cache-Control: no-store');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function positiveId($value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    return $id === false ? 0 : $id;
}

function findNews(PDO $pdo, int $id)
{
    $statement = $pdo->prepare(
        'SELECT id, title, content FROM news WHERE id = ?'
    );
    $statement->execute([$id]);

    return $statement->fetch(PDO::FETCH_ASSOC);
}

$errors = [];
$id = 0;
$title = '';
$content = '';
$editing = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_post();
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $id = positiveId($_POST['id'] ?? null);
    $title = is_string($_POST['title'] ?? null) ? $_POST['title'] : '';
    $content = is_string($_POST['content'] ?? null) ? $_POST['content'] : '';
    $editing = $action === 'update';

    if (!in_array($action, ['create', 'update', 'delete'], true)) {
        $errors[] = 'Неизвестная операция.';
    } elseif ($action !== 'create' && ($id === 0 || !findNews($pdo, $id))) {
        http_response_code(404);
        $errors[] = 'Новость не найдена. Вернитесь к списку.';
    }

    if (in_array($action, ['create', 'update'], true)) {
        $trimmedTitle = trim($title);
        $trimmedContent = trim($content);

        if ($trimmedTitle === '' || mb_strlen($trimmedTitle, 'UTF-8') > 255) {
            $errors[] = 'Заголовок должен содержать от 1 до 255 символов.';
        }
        if ($trimmedContent === '' || mb_strlen($trimmedContent, 'UTF-8') > 10000) {
            $errors[] = 'Текст должен содержать от 1 до 10000 символов.';
        }
    }

    if (!$errors) {
        if ($action === 'create') {
            $statement = $pdo->prepare(
                'INSERT INTO news (title, content) VALUES (?, ?)'
            );
            $statement->execute([trim($title), trim($content)]);
        } elseif ($action === 'update') {
            $statement = $pdo->prepare(
                'UPDATE news SET title = ?, content = ? WHERE id = ?'
            );
            $statement->execute([trim($title), trim($content), $id]);
        } else {
            $statement = $pdo->prepare('DELETE FROM news WHERE id = ?');
            $statement->execute([$id]);
        }

        header('Location: admin.php', true, 303);
        exit;
    }
} elseif (isset($_GET['edit'])) {
    $id = positiveId($_GET['edit']);
    $item = $id > 0 ? findNews($pdo, $id) : false;

    if (!$item) {
        http_response_code(404);
        $errors[] = 'Новость не найдена.';
    } else {
        $editing = true;
        $title = $item['title'];
        $content = $item['content'];
    }
}

$news = $pdo->query(
    'SELECT id, title, content, created_at FROM news ORDER BY id DESC'
)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Управление новостями</title>
</head>
<body>
<p>Буц Иван Алексеевич · БИ-401 · Лабораторная работа №13</p>
    <nav>
        <a href="profile.php">Профиль</a>
        <a href="news-app.html">Новости (API)</a>
        <a href="admin.php">Управление</a>
    </nav>

    <main>
        <h1>Управление новостями</h1>

        <?php foreach ($errors as $error): ?>
            <p role="alert"><?= e($error) ?></p>
        <?php endforeach; ?>

        <h2><?= $editing ? 'Редактирование новости' : 'Добавление новости' ?></h2>
        <form method="post" action="admin.php">
            <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
            <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
            <input type="hidden" name="id" value="<?= $id ?>">

            <p>
                <label for="title">Заголовок</label><br>
                <input id="title" name="title" maxlength="255" required
                       value="<?= e($title) ?>">
            </p>
            <p>
                <label for="content">Текст новости</label><br>
                <textarea id="content" name="content" maxlength="10000"
                          rows="6" required><?= e($content) ?></textarea>
            </p>
            <button type="submit">Сохранить</button>
            <a href="admin.php">К новой записи</a>
        </form>

        <h2>Все новости</h2>
        <?php if (!$news): ?>
            <p>Новостей пока нет.</p>
        <?php endif; ?>

        <?php foreach ($news as $item): ?>
            <article>
                <h3><?= e($item['title']) ?></h3>
                <p><?= e($item['created_at']) ?></p>
                <p><?= nl2br(e($item['content'])) ?></p>
                <a href="admin.php?edit=<?= (int) $item['id'] ?>">Редактировать</a>

                <form method="post" action="admin.php">
                    <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                    <button type="submit">Удалить</button>
                </form>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
