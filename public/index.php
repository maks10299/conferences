<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/local.php';

$drivers = PDO::getAvailableDrivers();

try {
    $dsn = "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4";

    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->query('SELECT 1');
    $message = 'База данных доступна';
} catch (PDOException $e) {
    $message = 'Ошибка подключения к базе данных';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Проверка окружения</title>
</head>
<body>
    <h1>Конференции.РФ</h1>
    <h2>Проверка рабочего окружения</h2>

    <p>Версия PHP: <?= PHP_VERSION ?></p>
    <p>Драйверы PDO: <?= htmlspecialchars(implode(', ', $drivers)) ?></p>
    <p>mbstring: <?= extension_loaded('mbstring') ? 'Подключено' : 'Отсутствует' ?></p>
    <p><strong><?= htmlspecialchars($message) ?></strong></p>
</body>
</html>