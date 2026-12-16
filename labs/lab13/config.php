<?php
declare(strict_types=1);
$pdo = new PDO(getenv('SITE_DB_DSN') ?: 'mysql:host=127.0.0.1;port=3307;dbname=site;charset=utf8mb4', getenv('SITE_DB_USER') ?: 'root', getenv('SITE_DB_PASSWORD') ?: '', [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
