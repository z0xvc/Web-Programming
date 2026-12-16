<?php
require_once __DIR__ . '/includes/bootstrap.php';

$rawQ = field($_GET, 'q');
$rawLevel = field($_GET, 'level');
$rawSort = field($_GET, 'sort');
$rawPage = field($_GET, 'page');

if ($rawQ === null || $rawLevel === null || $rawSort === null || $rawPage === null) {
    http_response_code(400);
    exit('Некорректный формат параметров запроса.');
}

$q = trim($rawQ);
if (!mb_check_encoding($q, 'UTF-8') || mb_strlen($q, 'UTF-8') > 100) {
    http_response_code(400);
    exit('Поисковый запрос не должен превышать 100 символов.');
}

$level = trim($rawLevel);
if ($level !== '' && !in_array($level, allowedLevels(), true)) {
    http_response_code(400);
    exit('Недопустимое значение уровня.');
}

$sortMap = [
    'new' => 'created_at DESC, id DESC',
    'old' => 'created_at ASC, id ASC',
    'title' => 'title ASC, id ASC',
];
$sort = $rawSort === '' ? 'new' : trim($rawSort);
if (!array_key_exists($sort, $sortMap)) {
    http_response_code(400);
    exit('Недопустимый параметр сортировки.');
}
$orderBy = $sortMap[$sort];

if ($rawPage === '') {
    $page = 1;
} else {
    $page = positiveId($rawPage);
    if ($page === 0) {
        http_response_code(400);
        exit('Номер страницы должен быть положительным целым числом.');
    }
}

$where = [];
$params = [];
if ($q !== '') {
    $where[] = 'title LIKE ?';
    $params[] = '%' . $q . '%';
}
if ($level !== '') {
    $where[] = 'level = ?';
    $params[] = $level;
}
$whereSql = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM news' . $whereSql);
$countStmt->execute($params);
$totalItems = (int) $countStmt->fetchColumn();
$totalPages = $totalItems > 0 ? (int) ceil($totalItems / $perPage) : 0;

if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}
$offset = $totalPages > 0 ? ($page - 1) * $perPage : 0;

$items = [];
if ($totalItems > 0) {
    $sql = 'SELECT id, title, content, created_at, level FROM news' . $whereSql . ' ORDER BY ' . $orderBy . ' LIMIT ? OFFSET ?';
    $stmt = $pdo->prepare($sql);
    $idx = 1;
    foreach ($params as $val) {
        $stmt->bindValue($idx, $val, PDO::PARAM_STR);
        $idx++;
    }
    $stmt->bindValue($idx, $perPage, PDO::PARAM_INT);
    $stmt->bindValue($idx + 1, $offset, PDO::PARAM_INT);
    $stmt->execute();
    $items = $stmt->fetchAll();
}

$savedIds = isset($_SESSION['saved_news']) && is_array($_SESSION['saved_news']) ? $_SESSION['saved_news'] : [];

function pageUrl(int $targetPage, string $q, string $level, string $sort): string
{
    $query = ['page' => $targetPage];
    if ($q !== '') {
        $query['q'] = $q;
    }
    if ($level !== '') {
        $query['level'] = $level;
    }
    if ($sort !== 'new') {
        $query['sort'] = $sort;
    }
    return 'catalog.php?' . http_build_query($query);
}

$pageTitle = 'Каталог новостей';
$currentPage = 'catalog';
$extraScripts = ['catalog.js'];
require __DIR__ . '/includes/header.php';
?>
<h1>Каталог новостей</h1>

<form class="filters" action="catalog.php" method="get">
    <label>Поиск по заголовку
        <input type="search" name="q" maxlength="100" value="<?= e($q) ?>" placeholder="Например: лаборатория">
    </label>
    <label>Уровень
        <select name="level">
            <option value="">Все уровни</option>
            <?php foreach (allowedLevels() as $st): ?>
                <option value="<?= e($st) ?>"<?= $level === $st ? ' selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Сортировка
        <select name="sort">
            <option value="new"<?= $sort === 'new' ? ' selected' : '' ?>>Сначала новые</option>
            <option value="old"<?= $sort === 'old' ? ' selected' : '' ?>>Сначала старые</option>
            <option value="title"<?= $sort === 'title' ? ' selected' : '' ?>>По заголовку</option>
        </select>
    </label>
    <button type="submit">Применить фильтр</button>
    <?php if ($q !== '' || $level !== '' || $sort !== 'new'): ?>
        <a href="catalog.php">Сбросить</a>
    <?php endif; ?>
</form>

<div class="toolbar">
    <p class="meta" id="visible-counter">Найдено новостей: <?= $totalItems ?> (на странице: <?= count($items) ?>)</p>
    <button type="button" id="toggle-desc">Скрыть описания</button>
</div>

<?php if (!$items): ?>
    <p>Ничего не найдено.</p>
<?php else: ?>
    <div class="grid" id="news-grid">
        <?php foreach ($items as $item): ?>
            <?php $isSaved = in_array((int) $item['id'], $savedIds, true); ?>
            <article class="card">
                <span class="<?= e(levelClass($item['level'])) ?>">Уровень: <?= e(levelLabel($item['level'])) ?></span>
                <h2><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= e($item['title']) ?></a></h2>
                <p class="meta"><time datetime="<?= e($item['created_at']) ?>"><?= e($item['created_at']) ?></time></p>
                <p class="card-desc"><?= e(shortText($item['content'])) ?></p>
                <div class="actions">
                    <a href="detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
                    <?php if ($authUser !== null): ?>
                    <form class="inline-form" method="post" action="saved.php">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <input type="hidden" name="action" value="<?= $isSaved ? 'remove' : 'add' ?>">
                        <button type="submit"><?= $isSaved ? 'Убрать из избранного' : 'Сохранить для чтения' ?></button>
                    </form>
                    <?php else: ?><a href="login.php">Войти, чтобы сохранить</a><?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($totalPages > 0): ?>
    <nav class="pager" aria-label="Пагинация">
        <?php if ($page > 1): ?>
            <a href="<?= e(pageUrl($page - 1, $q, $level, $sort)) ?>">Назад</a>
        <?php endif; ?>
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php if ($p === $page): ?>
                <span aria-current="page"><?= $p ?></span>
            <?php else: ?>
                <a href="<?= e(pageUrl($p, $q, $level, $sort)) ?>"><?= $p ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <a href="<?= e(pageUrl($page + 1, $q, $level, $sort)) ?>">Вперёд</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
