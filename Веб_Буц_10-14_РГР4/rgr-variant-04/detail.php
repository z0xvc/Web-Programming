<?php
require_once __DIR__ . '/includes/bootstrap.php';

$rawId = field($_GET, 'id');
if ($rawId === null) {
    http_response_code(400);
    exit('Некорректный идентификатор новости.');
}
$id = positiveId($rawId);
if ($id === 0) {
    http_response_code(400);
    exit('Идентификатор новости должен быть положительным целым числом.');
}

$stmt = $pdo->prepare('SELECT id, title, content, created_at, level FROM news WHERE id = ?');
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) {
    http_response_code(404);
    $pageTitle = 'Новость не найдена';
    $currentPage = 'catalog';
    require __DIR__ . '/includes/header.php';
    echo '<h1>Новость не найдена</h1><p>Запрошенная запись отсутствует.</p><p><a href="catalog.php">Вернуться к каталогу</a></p>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$savedIds = isset($_SESSION['saved_news']) && is_array($_SESSION['saved_news']) ? $_SESSION['saved_news'] : [];
$isSaved = in_array((int) $news['id'], $savedIds, true);

$pageTitle = $news['title'];
$currentPage = 'catalog';
require __DIR__ . '/includes/header.php';
?>
<p><a href="catalog.php">← Вернуться к списку новостей</a></p>
<article class="card">
    <span class="<?= e(levelClass($news['level'])) ?>">Уровень: <?= e(levelLabel($news['level'])) ?></span>
    <h1><?= e($news['title']) ?></h1>
    <p class="meta">Дата создания: <time datetime="<?= e($news['created_at']) ?>"><?= e($news['created_at']) ?></time></p>
    <p><?= nl2br(e($news['content'])) ?></p>
    <div class="actions">
        <?php if ($authUser !== null): ?>
                    <form class="inline-form" method="post" action="saved.php">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int) $news['id'] ?>">
            <input type="hidden" name="action" value="<?= $isSaved ? 'remove' : 'add' ?>">
            <button type="submit"><?= $isSaved ? 'Убрать из избранного' : 'Сохранить в избранное' ?></button>
        </form>
                    <?php else: ?><a href="login.php">Войти, чтобы сохранить</a><?php endif; ?>
    </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
