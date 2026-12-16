<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'API-панель новостей';
$currentPage = 'api-app';
$extraScripts = ['api-app.js'];
require __DIR__ . '/includes/header.php';
?>
<h1>Новости через Fetch API</h1>
<p>Просмотр списка доступен всем. Добавление и удаление выполняются только администратором.</p>

<form id="api-form" hidden>
    <p><label>Заголовок (3–120 символов) <input type="text" name="title" maxlength="120" required></label></p>
    <p><label>Уровень
        <select name="level">
            <option value="Колледж">Колледж</option>
            <option value="Город">Город</option>
            <option value="Регион">Регион</option>
        </select>
    </label></p>
    <p><label>Описание (20–3000 символов) <textarea name="content" rows="4" maxlength="3000" required></textarea></label></p>
    <button type="submit">Добавить через API</button>
</form>

<p id="api-level" role="status" aria-live="polite"></p>
<p><button type="button" id="api-reload">Обновить список</button></p>
<div class="grid" id="api-list"></div>

<?php require __DIR__ . '/includes/footer.php'; ?>
