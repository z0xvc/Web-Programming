<?php
require_once __DIR__ . '/includes/bootstrap.php';

$contacts = $pdo->query('SELECT id, name, email, address, working_hours FROM contacts ORDER BY id ASC')->fetchAll();

$pageTitle = 'Контакты';
$currentPage = 'contacts';
require __DIR__ . '/includes/header.php';
?>
<h1>Контакты редакции</h1>
<?php if (!$contacts): ?>
    <p>Контактная информация пока не добавлена.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($contacts as $contact): ?>
            <article class="card">
                <h2><?= e($contact['name']) ?></h2>
                <p><strong>Email:</strong> <?= e($contact['email']) ?></p>
                <p><strong>Адрес:</strong> <?= e($contact['address']) ?></p>
                <p><strong>Режим работы:</strong> <?= e($contact['working_hours']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
