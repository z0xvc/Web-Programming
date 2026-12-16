<?php
require_once __DIR__ . '/includes/bootstrap.php';

$allNews = $pdo->query('SELECT id, title, content, created_at, level FROM news ORDER BY created_at DESC, id DESC')->fetchAll();
$stats = newsStats($allNews);
$latest = array_slice($allNews, 0, 3);

$pageTitle = 'Главная';
$currentPage = 'index';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1><?= e($siteTitle) ?></h1>
    <p>Открытия, студенческие исследования и научные события колледжа, города и региона.</p>
    <a class="button" href="catalog.php">Перейти к списку новостей</a>
</section>

<section class="stats-bar" aria-label="Статистика новостей">
    <div class="stat-box">
        <span>Всего новостей</span>
        <strong><?= (int) $stats['total'] ?></strong>
    </div>
    <div class="stat-box">
        <span>Средняя длина заголовка</span>
        <strong><?= e((string) $stats['avg_title']) ?> симв.</strong>
    </div>

</section>

<h2>Последние новости</h2>
<?php if (!$latest): ?>
    <p>Новостей пока нет.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($latest as $item): ?>
            <article class="card">
                <span class="<?= e(levelClass($item['level'])) ?>">Уровень: <?= e(levelLabel($item['level'])) ?></span>
                <h3><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= e($item['title']) ?></a></h3>
                <p class="meta"><time datetime="<?= e($item['created_at']) ?>"><?= e($item['created_at']) ?></time></p>
                <p><?= e(shortText($item['content'])) ?></p>
                <a href="detail.php?id=<?= (int) $item['id'] ?>">Подробнее</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
